<?php

namespace modmore\Commerce\Gateways;

use Commerce;
use comOrder;
use comPaymentMethod;
use comTransaction;
use comTransactionLog;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Gateways\Exceptions\InvalidStateException;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\AuthorizationGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\CapturedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\RedirectTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\SharedWebhookGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;
use modmore\Commerce\Gateways\Stripe\Card\PaymentIntentTransaction;
use modmore\Commerce\Pricing\Price;
use modUser;
use modUserProfile;
use Stripe\Customer;
use Stripe\Event;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\ExceptionInterface;
use Stripe\Exception\SignatureVerificationException;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Stripe\SetupIntent;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

class Stripe implements GatewayInterface, WebhookGatewayInterface, SharedWebhookGatewayInterface, AuthorizationGatewayInterface
{
    private const EXTENDED_FIELD = '_commerce_stripe_customer';
    private const ORDER_PAYMENT_INTENT_KEY = 'stripe_payment_intent';

    /**
     * A PaymentIntent can only be cancelled if it has one of these statuses.
     */
    private const CANCEL_STATUSES = [
        'requires_payment_method',
        'requires_capture',
        'requires_confirmation',
        'requires_action',
        'processing'
    ];

    protected bool $hasApiKey = true;
    private AdapterInterface $adapter;
    private Commerce $commerce;
    private comPaymentMethod $method;
    protected ?StripeClient $stripe = null;
    private bool $useAuthorization;

    public function __construct(Commerce $commerce, comPaymentMethod $method)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->method = $method;

        $apiKey = $this->method->getProperty('apiKey');
        if (empty($apiKey)) {
            $this->hasApiKey = false;
        }
        $this->useAuthorization = (bool)$method->getProperty('use_authorization', false);

        \Stripe\Stripe::setAppInfo('Commerce/StripeCard', (string)$commerce->version, 'https://www.modmore.com/commerce/', 'pp_partner_J0Qgqguj6xMLgp');

        try {
            $this->stripe = new StripeClient($apiKey);
        } catch (ExceptionInterface $e) {
            $this->adapter->log(1, '[Commerce/Stripe] Can\'t initialise Stripe gateway Client instance: ' . $e->getMessage());
            return;
        }

        $wh = $this->method->getProperty('webhookSecret');
        if (empty($wh) && !empty($this->method->getProperty('apiKey'))) {
            try {
                $webhook = $this->stripe->webhookEndpoints->create([
                    'url' => GatewayHelper::getSharedNotifyURL($method),
                    'enabled_events' => [
                        'payment_intent.succeeded',
                        'payment_intent.payment_failed',
                        'payment_intent.amount_capturable_updated',
                    ],
                ]);

                $whs = $webhook->secret;
                if (!empty($whs)) {
                    $this->method->setProperty('webhookSecret', $whs);
                    $this->method->save();
                }
            } catch (ExceptionInterface $e) {
                $this->adapter->log(1, 'Could not create webhook for StripeCard payment method ' . $method->get('name') . ': ' . $e->getMessage());
            }
        }
    }

    /**
     * Render the payment gateway for the customer; this may show issuers or a card form, for example.
     *
     * @param comOrder $order
     * @return string
     */
    public function view(comOrder $order): string
    {
        $transaction = $this->getDraftTransaction($order);

        $intent = $this->getPaymentIntent($order, $transaction);
        if (!$intent) {
            return '';
        }
        $transaction->set('reference', $intent->id);
        $transaction->save();

        // We don't want succeeded intents on the payment page
        if ($intent->status === 'succeeded') {
            $intent = $this->getPaymentIntent($order, null, true);
        }

        $publishableKey = $this->method->getProperty('publishableKey');
        $billingAddress = $order->getBillingAddress();

        try {
            return $this->commerce->view()->render('frontend/gateways/stripe/stripe_paymentelement.twig', [
                'publishableKey' => $publishableKey,
                'intent_secret' => $intent->client_secret,
                'method' => $this->method->get('id'),
                'billing' => $billingAddress ? $billingAddress->toArray() : [],
                'return_url' => GatewayHelper::getReturnUrl($transaction),
                'capture_later' => $this->useAuthorization,
            ]);
        } catch (ViewException $e) {
            return '<p>Sorry, we ran into an unexpected error showing you the credit card form.</p>';
        }
    }

    /**
     * Handle the payment submit, returning an up-to-date instance of the PaymentInterface.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return AuthorizedTransactionInterface|PaymentIntentTransaction
     * @throws TransactionException
     */
    public function submit(comTransaction $transaction, array $data)
    {
        $order = $transaction->getOrder();
        if (!$order) {
            throw new InvalidStateException('Transaction without order encountered.');
        }

        $intent = $this->getPaymentIntent($order, $transaction);
        if (!$intent) {
            throw new TransactionException('Could not load or generate PaymentIntent; order already paid.');
        }
        if ($intent->status === 'requires_confirmation') {
            $transaction->log('Payment Intent status is awaiting_confirmation; attempting to confirm ' . $intent->id, comTransactionLog::SOURCE_GATEWAY, $intent->serializeParameters());
            $intent->confirm();
        }
        return new PaymentIntentTransaction($intent);
    }

    /**
     * Handle the customer returning to the shop, typically only called after returning from a redirect.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return TransactionInterface|RedirectTransactionInterface
     * @throws TransactionException
     */
    public function returned(comTransaction $transaction, array $data)
    {
        return $this->submit($transaction, $data);
    }

    /**
     * Handle an incoming webhook. The transaction is identified via {@see StripeCard::identifyWebhookTransaction()}
     *
     * $data contains unfiltered information from $_REQUEST; not used by this gateway.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return WebhookTransactionInterface
     * @throws TransactionException
     */
    public function webhook(comTransaction $transaction, array $data)
    {
        $event = $this->getWebhookEvent();
        switch ($event->type) {
            case 'payment_intent.succeeded':
            case 'payment_intent.payment_failed':
            case 'payment_intent.amount_capturable_updated':
                try {
                    $intent = $this->stripe->paymentIntents->retrieve($event->data->object->id);
                    $transaction->log('Webhook event ' . $event->type . ' for intent ' . $event->data->object->id, comTransactionLog::SOURCE_GATEWAY, $intent->serializeParameters());
                } catch (ApiErrorException $e) {
                    // Re-throw as TransactionException so Commerce can handle accordingly
                    throw new TransactionException($e->getMessage(), $e->getCode(), $e);
                }

                if ($order = $transaction->getOrder()) {
                    $metadata = array_merge($intent->metadata->toArray(), [
                        'order_reference' => $order->get('reference') ?: 'n/a',
                        'transaction_id' => $transaction->get('id'),
                    ]);

                    // Ensure intent details are up-to-date
                    // If this throws an error, we don't re-throw this exception - it's an enhancement to have the desc/metadata updated, not a necessity
                    try {
                        $this->stripe->paymentIntents->update($event->data->object->id, [
                            'description' => GatewayHelper::getDescription($order),
                            'metadata' => $metadata
                        ]);
                    } catch (ApiErrorException $e) {
                        $transaction->log('Received ' . get_class($e) . ' attempting to update PaymentIntent description and metadata: ' . $e->getMessage(), comTransactionLog::SOURCE_GATEWAY);
                    }
                }

                return new PaymentIntentTransaction($intent);
        }

        throw new TransactionException('Unsupported webhook event "' . htmlentities($event->type) . '"');
    }

    /**
     * Identify the current comTransaction a webhook is about. This uses the meta data `transaction_id` or `order_id`
     * to find what's happening from the webhook event.
     *
     * Only handles payment_intent.succeeded/payment_intent.payment_failed events.
     *
     * @return comTransaction|false
     */
    public function identifyWebhookTransaction()
    {
        try {
            $event = $this->getWebhookEvent();
        } catch (TransactionException $e) {
            return false;
        }

        // Only trigger on payment_intent events
        if (!in_array($event->type, ['payment_intent.succeeded', 'payment_intent.payment_failed', 'payment_intent.amount_capturable_updated'], true)) {
            return false;
        }

        /** @var PaymentIntent $intent */
        $intent = $event->data->object;

        $attempts = 5;
        $currentAttempt = 0;

        while ($currentAttempt < $attempts) {
            $currentAttempt++;

            if (!isset($intent->metadata->transaction_id) || empty($intent->metadata->transaction_id)) {
                // If the transaction_id isn't set, the checkout is still processing, so let the webhook wait a little...
                sleep(1);
                // ... before reloading the intent data from Stripe ...
                try {
                    $intent = $this->stripe->paymentIntents->retrieve($intent->id);
                } catch (ApiErrorException $e) {
                }
                // .. and return to the start of the loop
                continue;
            }

            /** @var comTransaction $transaction */
            $transaction = $this->adapter->getObject('comTransaction', [
                'id' => $intent->metadata->transaction_id,
                'method' => $this->method->get('id'),
                'test' => $this->commerce->isTestMode()
            ]);

            if ($transaction instanceof comTransaction) {
                $transaction->log('Method ' . $this->method->get('name') . ' identified transaction for webhook (event ' . $event->id . ') based on transaction_id metadata after ' . $currentAttempt . ' attempt(s).', comTransactionLog::SOURCE_WEBHOOK);
                return $transaction;
            }
        }

        // Log to the order if set that the transaction could not be identified if we can find the order
        if (isset($intent->metadata->order_id)) {
            $order = $this->adapter->getObject('comOrder', [
                'id' => (int)$intent->metadata->order_id,
                'test' => $this->commerce->isTestMode(),
            ]);
            if ($order instanceof comOrder) {
                $order->log('Webhook request from Stripe for method ' . $this->method->get('name') . ' failed to find the relevant transaction (event ' . $event->id . ') after 5 attempts (1 second apart). This can happen when Stripe\'s webhook is faster than the front-end confirmation that Stripe was chosen as payment method. If you get this error _without_ a later successful webhook, this may indicate an issue with creating transactions.', false);
            }
        }

        return false;
    }

    /**
     * Either returns Stripe's Event object, with validated signature, or throws a TransactionException.
     *
     * @return Event
     * @throws TransactionException
     */
    private function getWebhookEvent(): Event
    {
        $endpoint_secret = $this->method->getProperty('webhookSecret');
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];

        try {
            return Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch (UnexpectedValueException $e) {
            throw new TransactionException('Invalid payload', 0, $e);
        } catch (SignatureVerificationException $e) {
            throw new TransactionException('Invalid payload signature', 0, $e);
        }
    }

    public function getGatewayProperties(comPaymentMethod $method): array
    {
        $fields = [];

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[apiKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.stripe.apiKey'),
            'description' => $this->adapter->lexicon('commerce.gateway.stripe.apiKey.desc'),
            'value' => $method->getProperty('apiKey'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[publishableKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.stripe.publishableKey'),
            'description' => $this->adapter->lexicon('commerce.gateway.stripe.publishableKey.desc'),
            'value' => $method->getProperty('publishableKey'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[webhookSecret]',
            'label' => $this->adapter->lexicon('commerce.gateway.stripe.webhookSecret'),
            'description' => $this->adapter->lexicon('commerce.gateway.stripe.webhookSecret.desc'),
            'value' => $method->getProperty('webhookSecret'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[use_authorization]',
            'label' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization'),
            'description' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization.stripe_description'),
            'value' => $method->getProperty('use_authorization'),
        ]);

        return $fields;
    }

    /**
     * @param comOrder $order
     * @param null $transaction
     * @param bool $createNewIntent Forcefully create a new payment intent
     * @return bool|PaymentIntent
     */
    private function getPaymentIntent(comOrder $order, $transaction = null, $createNewIntent = false)
    {
        if (!$this->hasApiKey || !$this->stripe) {
            throw new TransactionException('Payment Gateway is not configured correctly.');
        }

        if ($order->isPaid() || $order->isAuthorized()) {
            return false;
        }

        // If we have an existing intent, use it
        $id = $order->getProperty(self::ORDER_PAYMENT_INTENT_KEY);
        $intent = false;
        if ($id) {
            try {
                $intent = $this->stripe->paymentIntents->retrieve($id);
            } catch (ApiErrorException $e) {
                $order->log('Payment Intent ' . $id . ' cannot be retrieved from Stripe, received ' . get_class($e) . ': ' . $e->getMessage(), false);
            }
        }

        $intentData = [
            'currency' => $order->get('currency'),
            'description' => GatewayHelper::getDescription($order),
            'metadata' => [
                'order_id' => $order->get('id'),
                'order_reference' => $order->get('reference') ?: 'n/a',
                'user_id' => (int)$order->get('user'),
                'context' => $order->get('context'),
            ],
        ];

        if ($shipping = $order->getShippingAddress()) {
            $intentData['shipping'] = [
                'address' => [
                    'city' => $shipping->get('city'),
                    'country' => $shipping->get('country'),
                    'line1' => $shipping->get('address1'),
                    'line2' => $shipping->get('address2'),
                    'postal_code' => $shipping->get('zip'),
                ],
                'name' => $shipping->get('fullname') ?? $shipping->get('firstname') . ' ' . $shipping->get('lastname'),
            ];
        }

        if ($customer = $this->getCustomer($order)) {
            $intentData['customer'] = $customer->id;

            // Check current customer id on the payment intent.
            // [Issue #891]: A customer cannot be updated on an intent. A new intent is needed, so cancel this one.
            if (
                $intent instanceof PaymentIntent && $intent->customer !== $customer->id
                && in_array($intent->status, self::CANCEL_STATUSES)
            ) {
                $intent = $this->cancelPaymentIntent($intent);
            }
        }

        if ($transaction instanceof comTransaction) {
            $intentData['amount'] = $transaction->get('amount');
            $intentData['metadata']['transaction_id'] = $transaction->get('id');
        } else {
            // We calculate the total by taking total_due + the payment method cost.
            $intentData['amount'] = $order->get('total_due') + $this->method->getPrice($order);
        }
        if ($intentData['amount'] < 0) {
            throw new TransactionException('Cannot create a transaction for a negative amount');
        }

        try {
            // Create the intent if it doesn't exist or was cancelled
            if ($createNewIntent || !$intent || $intent->status === 'canceled') {
                $intentData['automatic_payment_methods'] = [
                    'enabled' => true,
                ];
                if ($this->useAuthorization) {
                    $intentData['payment_method_options'] = [
                        'card' => [
                            'capture_method' => 'manual',
                        ],
                    ];
                }
                $intent = $this->stripe->paymentIntents->create($intentData);
            }
            // Update description and metadata on success
            elseif ($intent->status === 'succeeded' || $intent->status === 'requires_capture') {
                $this->stripe->paymentIntents->update($id, [
                    'description' => $intentData['description'],
                    'metadata' => $intentData['metadata']
                ]);
            }
            // Make sure all info is up-to-date otherwise
            else {
                $this->stripe->paymentIntents->update($id, $intentData);
            }

            // Store the intent ID on the order, so it can be accessed from the view()
            $order->setProperty(self::ORDER_PAYMENT_INTENT_KEY, $intent->id);
            $order->save();
        } catch (ApiErrorException $e) {
            if ($transaction) {
                $transaction->log('[' . get_class($e) . '] ' . $e->getMessage() . ' while attempting to prepare PaymentIntent', comTransactionLog::SOURCE_GATEWAY);
            }
            $this->adapter->log(1, '[Commerce\Stripe] [' . get_class($e) . '] ' . $e->getMessage() . ' while attempting to prepare PaymentIntent. // ' . $e->getTraceAsString());
            throw new TransactionException('Received error from payment provider preparing the payment.');
        }

        return $intent;
    }


    /**
     * @param comOrder $order
     * @return Customer|null
     */
    private function getCustomer(comOrder $order): ?Customer
    {
        $customer = null;

        if ($uid = $order->get('user')) {
            /** @var modUser|\MODX\Revolution\modUser|null $user */
            $user = $this->adapter->getObject('modUser', ['id' => $uid]);
            /** @var modUserProfile|\MODX\Revolution\modUserProfile|null $profile */
            $profile = $this->adapter->getObject('modUserProfile', ['internalKey' => $uid]);
            if ($user && $profile) {
                $extended = $profile->get('extended');
                if (!is_array($extended)) {
                    $extended = [];
                }

                $customer = null;
                if (array_key_exists(self::EXTENDED_FIELD, $extended) && !empty($extended[self::EXTENDED_FIELD])) {
                    try {
                        $customer = $this->stripe->customers->retrieve($extended[self::EXTENDED_FIELD]);
                    } catch (ApiErrorException $e) {
                        $this->adapter->log(1, '[Commerce/Stripe] Exception while retrieving customer "' . $extended[self::EXTENDED_FIELD] . '": ' . $e->getMessage(), '', __METHOD__, __FILE__, __LINE__);
                    }
                }

                $data = [
                    'email' => trim($profile->get('email')),
                    'name' => $profile->get('fullname'),
                    'description' => $this->commerce->getOption('site_name') . ' - ' . $user->get('username'),
                    'metadata' => [
                        'user_id' => $user->get('id'),
                        'username' => $user->get('username'),
                    ]
                ];

                if ($customer) {
                    try {
                        $this->stripe->customers->update($customer->id, $data);
                    } catch (ApiErrorException $e) {
                        $this->adapter->log(1, '[Commerce/Stripe] Exception while updating customer "' . $extended[self::EXTENDED_FIELD] . '" with data ' . json_encode($data) . ': ' . $e->getMessage(), '', __METHOD__, __FILE__, __LINE__);
                    }
                } else {
                    try {
                        $customer = $this->stripe->customers->create($data);
                        $extended[self::EXTENDED_FIELD] = $customer->id;
                        $profile->set('extended', $extended);
                        $profile->save();
                    } catch (ApiErrorException $e) {
                        $this->adapter->log(1, '[Commerce/Stripe] Exception while creating new customer for user "' . $user->get('username') . '" with data ' . json_encode($data) . ': ' . $e->getMessage(), '', __METHOD__, __FILE__, __LINE__);
                    }
                }
            }
        }

        return $customer;
    }


    public function captureAuthorization(
        comTransaction $transaction,
        Price $amount,
        array $data = []
    ): AuthorizedTransactionInterface {
        $order = $transaction->getOrder();
        if (!$order) {
            throw new TransactionException('Order not found');
        }
        try {
            $intent = $this->stripe->paymentIntents->retrieve($transaction->get('reference'));
        } catch (ApiErrorException $e) {
            throw new TransactionException('Payment intent not loaded: ' . $e->getMessage());
        }

        if ($intent->status !== 'requires_capture') {
            throw new TransactionException('Payment Intent has unexpected status ' . $intent->status);
        }

        try {
            $intent->capture([
                'amount_to_capture' => $amount->getInteger(),
            ]);
        } catch (ApiErrorException $e) {
            throw new TransactionException('Failed capturing Payment Intent: ' . $e->getMessage());
        }

        return new PaymentIntentTransaction($intent);
    }

    /**
     * @param PaymentIntent $intent
     * @return PaymentIntent
     */
    private function cancelPaymentIntent(PaymentIntent $intent)
    {
        try {
            $intent = $this->stripe->paymentIntents->cancel($intent->id);
        } catch (ApiErrorException $e) {
            $this->adapter->log(1, '[Commerce/Stripe] Exception while attempting to cancel payment intent ' . $intent->id . ' due to updated "Customer": ' . $e->getMessage(), '', __METHOD__, __FILE__, __LINE__);
        }

        return $intent;
    }

    private function getDraftTransaction(comOrder $order): comTransaction
    {
        $id = (int)$order->getProperty('stripe_draft_transaction_' . $this->method->get('id'));
        /** @var comTransaction $transaction */
        $transaction = $this->adapter->getObject(comTransaction::class, [
            'id' => $id,
            'method' => $this->method->get('id'),
            'status' => comTransaction::STATUS_NEW,
        ]);

        $amount = $order->get('total_due');
        $fee = $this->method->getPrice($order, $amount);
        if (!$transaction) {
            /** @var comTransaction $transaction */
            $transaction = $this->adapter->newObject(comTransaction::class);
            $transaction->fromArray([
                'test' => $order->get('test'),
                'status' => comTransaction::STATUS_NEW,
                'method' => $this->method->get('id'),
                'currency' => $order->getCurrency()->get('alpha_code'),
                'amount' => $amount + $fee,
                'fee' => $fee,
                'created_on' => time(),
            ]);
            $order->addTransaction($transaction);
            $order->setProperty('stripe_draft_transaction_' . $this->method->get('id'), $transaction->get('id'));
            $transaction->log('Created draft transaction for PaymentIntent', comTransactionLog::SOURCE_GATEWAY);
        } else {
            // Make sure amount + fee is set
            $transaction->set('amount', $amount + $fee);
            $transaction->set('fee', $fee);
            $transaction->save();
        }

        return $transaction;
    }
}
