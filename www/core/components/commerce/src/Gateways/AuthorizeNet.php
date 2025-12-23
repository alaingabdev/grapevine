<?php

namespace modmore\Commerce\Gateways;

use Commerce;
use comOrder;
use comOrderAddress;
use comPaymentMethod;
use comTransaction;
use Throwable;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Gateways\Interfaces\AuthorizationGatewayInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Gateways\AuthorizeNet\SimpleClient;
use modmore\Commerce\Gateways\AuthorizeNet\Transaction;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;

/**
 * @package modmore\Commerce\Gateways
 */
final class AuthorizeNet implements GatewayInterface, AuthorizationGatewayInterface
{
    private AdapterInterface $adapter;
    private Commerce $commerce;
    private comPaymentMethod $method;
    private SimpleClient $client;

    public function __construct(Commerce $commerce, comPaymentMethod $method)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->method = $method;
        $this->client = new SimpleClient($method);
    }

    /**
     * The Braintree gateway currently accepts these properties:
     * - merchantId
     * - publicKey
     * - privateKey
     *
     * @param comPaymentMethod $method
     * @return Field[]
     */
    public function getGatewayProperties(comPaymentMethod $method): array
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[apiLoginId]',
            'label' => $this->adapter->lexicon('commerce.gateway.authnet.api_login_id'),
            'description' => $this->adapter->lexicon('commerce.gateway.authnet.api_login_id.description'),
            'value' => $method->getProperty('apiLoginId'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[transactionKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.authnet.transaction_key'),
            'description' => $this->adapter->lexicon('commerce.gateway.authnet.transaction_key.description'),
            'value' => $method->getProperty('transactionKey'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[clientKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.authnet.client_key'),
            'description' => $this->adapter->lexicon('commerce.gateway.authnet.client_key.description'),
            'value' => $method->getProperty('clientKey'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[use_authorization]',
            'label' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization'),
            'description' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization.authnet_description'),
            'value' => $method->getProperty('use_authorization'),
        ]);

        if ($method->getProperty('apiLoginId')) {
            try {
                $result = $this->client->send([
                    'authenticateTestRequest' => [
                        'merchantAuthentication' => $this->client->merchantAuthentication(),
                    ]
                ]);

                foreach ($result['messages']['message'] as $msg) {
                    $fields[] = new DescriptionField($this->commerce, [
                        'label' => $this->adapter->lexicon('commerce.gateway.authnet.authentication_' . $result['messages']['resultCode']),
                        'description' => $msg['code'] . ' - ' . $msg['text'],
                    ]);
                }
            } catch (Throwable $e) {
                $fields[] = new DescriptionField($this->commerce, [
                    'label' => $this->adapter->lexicon('commerce.gateway.authnet.authentication_Error'),
                    'description' => get_class($e) . ': ' . $e->getMessage(),
                ]);
            }
        }

        return $fields;
    }

    public function view(comOrder $order): string
    {
        try {
            return $this->commerce->view()->render('frontend/gateways/authorizenet/form.twig', [
                'js_url' => $this->commerce->isTestMode() ? 'https://jstest.authorize.net/v1/Accept.js' : 'https://js.authorize.net/v1/Accept.js',
                'apiLoginId' => $this->method->getProperty('apiLoginId'),
                'clientKey' => $this->method->getProperty('clientKey'),
                'method' => $this->method->get('id'),
            ]);
        } catch (ViewException $e) {
            $this->adapter->log(1, 'ViewException rendering frontend/gateways/authorizenet/form.twig: ' . $e->getMessage());
            return 'Sorry, we can\'t show you this credit card form right now.';
        }
    }

    public function submit(comTransaction $transaction, array $data): Transaction
    {
        if (empty($data['opaqueDataDescriptor']) || empty($data['opaqueDataValue'])) {
            throw new TransactionException('Missing required information.');
        }
        $order = $transaction->getOrder();
        if (!$order) {
            throw new TransactionException('Order not found.');
        }

        /**
         * Authorize.net is strict about the ORDER IN WHICH FIELDS APPEAR
         * Which is ridiculous, but okay. So all accepted fields (as of March 2023) are included
         * as comments in the array building below, in the order they appear.
         */
        $authOnly = $this->method->getProperty('use_authorization');
        $requestData = [
            'merchantAuthentication' => $this->client->merchantAuthentication(),
            'refId' => $transaction->get('id'),
            'transactionRequest' => [
                'transactionType' => $authOnly ? 'authOnlyTransaction' : 'authCaptureTransaction',
                'amount' => number_format(round($transaction->get('amount') / 100), 2, '.', ''),
                'currencyCode' => $transaction->get('currency'),
                'payment' => [
                    'opaqueData' => [
                        'dataDescriptor' => $data['opaqueDataDescriptor'],
                        'dataValue' => $data['opaqueDataValue'],
                    ],
                ],
//                'profile', 'solution', 'callId', 'terminalNumber', 'authCode', 'refTransId', 'splitTenderId,',
                'order' => [
                    'invoiceNumber' => (string)($order->get('reference') ?: $order->get('id')),
                    'description' => GatewayHelper::getDescription($order),
                ],
//                'lineItems' => $this->lineItems($order), // consider adding in the future
//                'tax', 'duty', 'shipping', 'taxExempt', 'poNumber',
//                'customer' => [
//                    'type' => 'individual|business',
//                    'id' => '..',
//                    'email' => '..',
//                ],
                'billTo' => $this->mapAddress($order->getBillingAddress()),
                'shipTo' => $this->mapAddress($order->getShippingAddress(), 'shipping'),
//                'customerIP' => '',
//                'cardholderAuthentication', 'retail', 'employeeId',
//                'userFields' => [],
                'transactionSettings' => [
                    // Allowed values:
                    // emailCustomer, merchantEmail, allowPartialAuth, headerEmailReceipt, footerEmailReceipt,
                    // recurringBilling, duplicateWindow, testRequest
                    [
                        'setting' => [
                            'settingName' => 'duplicateWindow',
                            'settingValue' => 60,
                        ]
                    ]
                ],
//                'userFields', 'surcharge', 'merchantDescriptor', 'subMerchant', 'tip', 'processingOptions',
//                'subsequentAuthInformation', 'otherTax', 'shipFrom', 'authorizationIndicatorType'
            ]
        ];

        try {
            $result = $this->client->send([
                'createTransactionRequest' => $requestData,
            ]);
            return new Transaction(
                $result,
                $transaction,
                $authOnly ? Transaction::REQUEST_AUTH : Transaction::REQUEST_PAYMENT
            );
        } catch (Throwable $e) {
            $this->adapter->log(1, 'Unexpected error creating Authorize.net transaction with data: ' . json_encode([
                'createTransactionRequest' => $requestData,
            ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
            throw new TransactionException('[' . get_class($e) . ']' . $e->getMessage(), $e->getCode(), $e);
        }
    }

    public function returned(comTransaction $transaction, array $data): Transaction
    {
        return $this->submit($transaction, $data);
    }

    private function mapAddress(comOrderAddress $address, string $type = 'billing'): array
    {
        $first = $address->get('firstname');
        $last = $address->get('lastname');
        $full = $address->get('fullname');
        GatewayHelper::normalizeNames($first, $last, $full);

        $map = [
            'firstName' => $first,
            'lastName' => $last,
            'company' => $address->get('company'),
            'address' => $address->get('address1'),
            'city' => $address->get('city'),
            'state' => $address->get('state'),
            'zip' => $address->get('zip'),
            'country' => $address->get('country'),
            'phoneNumber' => $address->get('phone'),
        ];

        if ($type === 'shipping') {
            unset($map['phoneNumber']);
        }

        // Remove any empty elements
        return array_filter($map);
    }

    public function captureAuthorization(
        comTransaction $transaction,
        Price $amount,
        array $data = []
    ): Transaction {

        $order = $transaction->getOrder();
        if (!$order) {
            throw new TransactionException('No order.');
        }

        // Update the transaction amount. This is needed here because the transaction response
        // does not include the amount charged, but instead returns the transaction amount
        // if it was captured successfully.
        $transaction->set('amount', $amount->getInteger());

        $requestData = [
            'merchantAuthentication' => $this->client->merchantAuthentication(),
            'refId' => $transaction->get('id'),
            'transactionRequest' => [
                'transactionType' => 'priorAuthCaptureTransaction',
                'amount' => number_format(round($amount->getInteger() / 100, 2), 2, '.', ''),
                'currencyCode' => $transaction->get('currency'),
                'refTransId' => $transaction->get('reference'),
                'order' => [
                    'invoiceNumber' => (string)($order->get('reference') ?: $order->get('id')),
                    'description' => GatewayHelper::getDescription($order),
                ]
            ]
        ];

        try {
            $result = $this->client->send([
                'createTransactionRequest' => $requestData,
            ]);
            return new Transaction(
                $result,
                $transaction,
                Transaction::REQUEST_CAPTURE
            );
        } catch (Throwable $e) {
            $this->adapter->log(1, 'Unexpected error capturing Authorize.net transaction with data: ' . json_encode([
                    'createTransactionRequest' => $requestData,
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
            throw new TransactionException('[' . get_class($e) . ']' . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
