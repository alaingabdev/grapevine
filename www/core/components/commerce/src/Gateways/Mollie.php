<?php

namespace modmore\Commerce\Gateways;

use Commerce;
use comOrder;
use comPaymentMethod;
use comTransaction;
use comTransactionLog;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Gateways\Exceptions\InvalidStateException;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\RedirectTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;
use modmore\Commerce\Gateways\Mollie\MollieTransaction;
use Mollie\Api\Exceptions\ApiException;
use Mollie\Api\MollieApiClient;
use Mollie\Api\Resources\Method;
use Psr\Cache\InvalidArgumentException;

/**
 */
class Mollie implements GatewayInterface, WebhookGatewayInterface
{
    /**
     * @var AdapterInterface
     */
    private $adapter;
    /**
     * @var MollieApiClient
     */
    private $client;

    /**
     * @var Commerce
     */
    private $commerce;
    /**
     * @var comPaymentMethod
     */
    private $method;

    public function __construct(Commerce $commerce, comPaymentMethod $method)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->method = $method;
        $this->client = new MollieApiClient();
        try {
            $this->client->setApiKey($this->method->getProperty('apiKey'));
        } catch (ApiException $e) {
            $this->commerce->adapter->log(1, 'Failed initialising MollieApiClient: ' . $e->getMessage());
        }
    }

    /**
     *
     *
     * @param comOrder $order
     * @return string
     */
    public function view(comOrder $order): string
    {
        if ($this->method->getProperty('gatewayType') === 'card_on_page') {
            return $this->cardOnPageView($order);
        }
        return $this->hostedView();
    }

    /**
     * Displays the on page Mollie credit card form in the Commerce checkout.
     *
     * @param comOrder $order
     * @return string
     */
    public function cardOnPageView(comOrder $order): string
    {
        return $this->commerce->view()->render('frontend/gateways/mollie/mollie_card.twig', [
            'method' => $this->method->get('id'),
            'profile_id' => $this->method->getProperty('profileId'),
            'locale' => $this->formatLocale($this->adapter->getOption('locale', '', 'en_US', true)),
            'test_mode' => $this->commerce->isTestMode() ? 'true' : 'false'
        ]);
    }

    /**
     * Handles different locale formats according to: https://stackoverflow.com/a/15060052/9811495
     * and outputs the shortcode version Mollie expects e.g. en_US
     * @param string $locale
     * @return mixed|string
     */
    public function formatLocale(string $locale)
    {
        $separators = [
            '.', // 1. Handle 'en_US.UTF-8' format
            '@', // 2. Handle 'en_IE@euro ISO-8859-15' format
            ' '  // 3. Handle 'en_US ISO-8859-1' format
        ];
        foreach ($separators as $separator) {
            $parts = explode($separator, trim($locale));
            if (count($parts) > 1) {
                return $parts[0];
            }
        }

        return $locale;
    }

    /**
     * Displays a list of payment methods for Mollie's hosted gateway type.
     * Mollie can be used to accept numerous payment gateways, but for iDeal we show the specific banks that the user
     * can pay with as a dropdown.
     *
     * @return string
     */
    public function hostedView(): string
    {
        try {
            $paymentMethod = $this->method->getProperty('paymentMethod');

            // v1 -> v2 API migration
            if ($paymentMethod === 'mistercash') {
                $paymentMethod = 'bancontact';
            }

            if ($paymentMethod === 'show') {
                if ($methods = $this->getActivePaymentMethods()) {
                    return $this->commerce->view()->render('frontend/gateways/mollie/show_all.twig', [
                        'methods' => $methods,
                        'payment_method' => $this->method->get('id'),
                    ]);
                }
            } elseif ($info = $this->getPaymentMethod($paymentMethod)) {
                if (isset($info->issuers) && count($info->issuers) > 0) {
                    return $this->commerce->view()->render('frontend/gateways/mollie/method_issuers.twig', [
                        'issuers' => $info->issuers,
                        'method' => $this->method->get('id'),
                    ]);
                }
            }
        } catch (ViewException $e) {
            $this->adapter->log(1, 'ViewException rendering frontend/gateways/mollie/ideal_issuers.twig: ' . $e->getMessage());
            return ''; // special case - Mollie can handle bank selection off-site, so we don't need customer-facing error
        }

        return '';
    }

    /**
     * Handle the payment submit, returning an up-to-date instance of the PaymentInterface.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return TransactionInterface|RedirectTransactionInterface
     * @throws TransactionException
     */
    public function submit(comTransaction $transaction, array $data)
    {
        if ($this->method->getProperty('gatewayType') === 'card_on_page') {
            $paymentData = $this->getPaymentData($transaction);
            $paymentData['cardToken'] = $data['cardToken'];
            $paymentData['method'] = 'creditcard';
            $logMessage = 'Created ' . $transaction->get('amount_formatted') . ' payment with on page credit card method';
        } else {
            $pm = $this->method->getProperty('paymentMethod');
            if (empty($pm) || $pm === 'show') {
                $pm = array_key_exists('payment_method', $data) ? (string)$data['payment_method'] : '';
            }
            if (!$pmInfo = $this->getPaymentMethod($pm)) {
                $pm = false;
            }

            $paymentData = $this->getPaymentData($transaction);

            $logMessage = 'Created ' . $transaction->get('amount_formatted') . ' payment';
            if ($pm) {
                $paymentData['method'] = $pm;
                $logMessage .= ' with method ' . $pm;
            }
        }

        if ($this->method->getProperty('gatewayType') === 'card_on_page' || (isset($pm) && !empty($pm))) {
            $issuer = array_key_exists('issuer', $data) ? (string)$data['issuer'] : '';
            if (!empty($issuer)) {
                $paymentData['issuer'] = $issuer;
                $logMessage .= ' and issuer ' . $issuer;
            }
        }

        try {
            $payment = $this->client->payments->create($paymentData);
        } catch (ApiException $e) {
            $transaction->log($e->getMessage() . ' for paymentData: ' . json_encode($paymentData, JSON_INVALID_UTF8_SUBSTITUTE), comTransactionLog::SOURCE_GATEWAY);
            $this->adapter->log(1, $e->getMessage() . ' creating Mollie payment for transaction ' . $transaction->get('id') . ' (order ' . $transaction->get('order') . ') with paymentData: ' . json_encode($paymentData, JSON_INVALID_UTF8_SUBSTITUTE));
            throw new TransactionException($e->getMessage());
        }

        $logMessage .= ' with reference: ' . $payment->id;
        $transaction->log($logMessage, comTransactionLog::SOURCE_GATEWAY, $paymentData);

        return new MollieTransaction($this->adapter, $payment);
    }

    /**
     * @param comTransaction $transaction
     * @return array
     */
    public function getPaymentData(comTransaction $transaction): array
    {
        $order = $transaction->getOrder();
        if (!$order) {
            throw new InvalidStateException('Missing order for transaction.');
        }

        $paymentData = [
            'amount' => [
                'currency' => strtoupper($transaction->getCurrency()->get('alpha_code')),
                'value' => number_format($transaction->get('amount') / 100, $transaction->getCurrency()->get('subunits'), '.', ''),
            ],
            'description' => GatewayHelper::getDescription($transaction->getOrder()),
            'redirectUrl' => GatewayHelper::getReturnUrl($transaction),
            'webhookUrl' => GatewayHelper::getNotifyURL($transaction),
            'metadata' => [
                'order_id' => $transaction->get('order'),
                'transaction_id' => $transaction->get('id'),
                'user_id' => $this->commerce->getCurrentUserId(),
                'items' => [],
            ],
            'sequenceType' => 'oneoff',
            // 'customer' => $this->getCustomerId(),
            'locale' => $this->adapter->getOption('locale'),
        ];

        // Add at most 5 items to the transaction metadata
        $items = $order->getItems();
        $total = count($items);
        $i = 0;
        foreach ($items as $item) {
            $i++;
            $name = $item->get('name');
            $name = mb_strlen($name) > 50 ? mb_substr($name, 0, 47) . '...' : $name;
            $paymentData['metadata']['items'][] = $item->get('quantity') . 'x ' . $name;
            if ($i >= 5 && $total > $i) {
                $paymentData['metadata']['items'][] = $this->adapter->lexicon('commerce.order.plus_x_items', [
                    'quantity' => $total - $i,
                ]);
                break;
            }
        }

        if ($billingAddress = $order->getBillingAddress()) {
            $paymentData['billingAddress'] = [
                'streetAndNumber' => $billingAddress->get('address1'),
                'postalCode' => $billingAddress->get('zip'),
                'city' => $billingAddress->get('city'),
                'region' => $billingAddress->get('state'),
                'country' => $billingAddress->get('country'),
            ];
            $paymentData['billingEmail'] = $billingAddress->get('email');
            $paymentData['metadata']['billing'] = [
                'name' => $billingAddress->get('fullname') ?: $billingAddress->get('firstname') . ' ' . $billingAddress->get('lastname'),
                'email' => $billingAddress->get('email'),
            ];
        }
        if ($shippingAddress = $order->getShippingAddress()) {
            $paymentData['shippingAddress'] = [
                'streetAndNumber' => $shippingAddress->get('address1'),
                'postalCode' => $shippingAddress->get('zip'),
                'city' => $shippingAddress->get('city'),
                'region' => $shippingAddress->get('state'),
                'country' => $shippingAddress->get('country'),
            ];
        }

        return $paymentData;
    }

    /**
     * Handle the customer returning to the shop, typically only called after returning from a redirect.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return MollieTransaction
     * @throws TransactionException
     */
    public function returned(comTransaction $transaction, array $data)
    {
        $id = $transaction->get('reference');
        try {
            $payment = $this->client->payments->get($id);
        } catch (ApiException $e) {
            $transaction->log('Can\'t load payment ' . $id . ': ' . $e->getMessage(), comTransactionLog::SOURCE_GATEWAY);
            throw new TransactionException($e->getMessage(), $e->getCode(), $e);
        }

        return new MollieTransaction($this->adapter, $payment);
    }

    /**
     * Handle an incoming webhook. Webhook URLs, and fetching the transaction in the webhook, happen transparently.
     *
     * $data contains unfiltered information from $_REQUEST.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return WebhookTransactionInterface
     * @throws TransactionException
     */
    public function webhook(comTransaction $transaction, array $data)
    {
        $id = $transaction->get('reference');
        if (!array_key_exists('id', $data) || $id !== $data['id']) {
            $transaction->log('Received webhook, however payment ID "' . htmlentities($data['id']) . '" does not match stored payment "' . $id . '"', comTransactionLog::SOURCE_GATEWAY);
            throw new TransactionException('Invalid request: payment ID "' . htmlentities($data['id']) . '" does not match stored payment "' . $id . '"');
        }

        try {
            $payment = $this->client->payments->get($id);
        } catch (ApiException $e) {
            $transaction->log('Can\'t load payment ' . $id . ': ' . $e->getMessage(), comTransactionLog::SOURCE_GATEWAY);
            throw new TransactionException('Can\'t load payment status: ' . $e->getMessage());
        }

        $transaction->log('Current payment status: ' . $payment->status, comTransactionLog::SOURCE_GATEWAY);

        return new MollieTransaction($this->adapter, $payment);
    }

    /**
     * The Mollie gateway currently accepts two properties:
     * - publishableKey
     * - apiKey
     *
     * @param \comPaymentMethod $method
     * @return array
     */
    public function getGatewayProperties(\comPaymentMethod $method)
    {
        $fields = [];

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[apiKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.mollie.api_key'),
            'description' => $this->adapter->lexicon('commerce.gateway.mollie.api_key.description'),
            'value' => $method->getProperty('apiKey'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[profileId]',
            'label' => $this->adapter->lexicon('commerce.gateway.mollie.profile_id'),
            'description' => $this->adapter->lexicon('commerce.gateway.mollie.profile_id.description'),
            'value' => $method->getProperty('profileId')
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'properties[gatewayType]',
            'label' => $this->adapter->lexicon('commerce.gateway.mollie.gateway_type'),
            'description' => $this->adapter->lexicon('commerce.gateway.mollie.gateway_type.description'),
            'options' => [
                [
                    'label' => $this->adapter->lexicon('commerce.gateway.mollie.gateway_type.hosted'),
                    'value' => 'hosted'
                ],
                [
                    'label' => $this->adapter->lexicon('commerce.gateway.mollie.gateway_type.card_on_page'),
                    'value' => 'card_on_page'
                ]
            ],
            'validation' => [
                new Required(),
            ],
            'value' => $method->getProperty('gatewayType')
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[paymentMethod]',
            'label' => $this->adapter->lexicon('commerce.gateway.mollie.payment_method'),
            'description' => $this->adapter->lexicon('commerce.gateway.mollie.payment_method.description') . ' applepay bancontact banktransfer belfius creditcard directdebit eps giftcard giropay ideal inghomepay kbc paypal paysafecard przelewy24 sofort',
            'value' => $method->getProperty('paymentMethod'),
        ]);

        return $fields;
    }

    /**
     * @return Method[]
     */
    private function getActivePaymentMethods(): array
    {
        $locale = $this->adapter->getOption('locale');
        $service = $this->adapter->getCacheService('commerce_mollie');
        try {
            $cleanLocale = str_replace(['_', '-', '.', ' '], '', strtolower($locale));
            $item = $service->getItem('methods_' . ($this->commerce->isTestMode() ? 'test' : 'live') . '_' . $cleanLocale);
        } catch (InvalidArgumentException $e) {
            return [];
        }

        $cached = $item->isHit() ? $item->get() : null;
        if ($cached) {
            return $cached;
        }

        $data = [];
        try {
            /** @var Method[] $methods */
            $methods = $this->client->methods->allActive([
                'include' => 'issuers',
                'locale' => $locale,
            ]);
            foreach ($methods as $method) {
                $data[$method->id] = $method;
            }
        } catch (ApiException $e) {
            return [];
        }

        // Save data for an hour
        $item->set($data);
        $item->expiresAfter(600);
        $service->save($item);

        return $data;
    }

    /**
     * @param string $id
     * @return bool|Method
     */
    private function getPaymentMethod($id)
    {
        $methods = $this->getActivePaymentMethods();

        if (array_key_exists($id, $methods)) {
            return $methods[$id];
        }
        return false;
    }

    /**
     * @return MollieApiClient
     */
    public function getClient(): MollieApiClient
    {
        return $this->client;
    }
}
