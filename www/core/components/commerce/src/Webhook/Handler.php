<?php

namespace modmore\Commerce\Webhook;

use comOrder;
use comPaymentMethod;
use comTransaction;
use comTransactionLog;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\SharedWebhookGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;

final class Handler
{
    /**
     * @var \modmore\Commerce\Adapter\AdapterInterface
     */
    private $adapter;
    /**
     * @var \Commerce
     */
    private $commerce;
    /**
     * @var bool
     */
    private $logging;

    public function __construct(\Commerce $commerce, $suppressLogging = false)
    {
        $this->commerce = $commerce;
        $this->adapter = $this->commerce->adapter;
        $this->logging = !$suppressLogging;
    }

    public function handle(comTransaction $transaction, array $data): Response
    {
        $transactionId = $transaction->get('id');
        // Load the payment method object
        $method = $transaction->getMethod();
        if (!($method instanceof comPaymentMethod)) {
            if ($this->logging) {
                $this->adapter->log(1, '[Commerce notify.php] Failed webhook request for transaction ' . $transactionId . ' - cannot load method ' . $transaction->get('method'));
            }
            $transaction->log('Cannot load comPaymentMethod for transaction', comTransactionLog::SOURCE_WEBHOOK);
            return new Response(
                503,
                '<h1>Error</h1><p>Cannot load payment method.</p>',
                'method_not_found'
            );
        }

        // Load the Gateway instance
        $gateway = $method->getGatewayInstance();
        if (!($gateway instanceof GatewayInterface)) {
            if ($this->logging) {
                $this->adapter->log(1, '[Commerce notify.php] Failed webhook request for transaction ' . $transactionId . ' - cannot load gateway instance from method.');
            }
            $transaction->log('Cannot load GatewayInterface for transaction from method ' . $method->get('name'), comTransactionLog::SOURCE_WEBHOOK);
            return new Response(
                404,
                '<h1>Error</h1><p>Cannot load payment gateway.</p>',
                'gateway_not_found'
            );
        }

        // Make sure the gateway implements the webhook interface; if it doesn't this request shouldn't have happened
        if (!($gateway instanceof WebhookGatewayInterface)) {
            if ($this->logging) {
                $this->adapter->log(1, '[Commerce notify.php] Failed webhook request for transaction ' . $transactionId . ' - gateway ' . get_class($gateway) . ' does not implement the WebhookGatewayInterface.');
            }
            $transaction->log('Gateway ' . get_class($gateway) . ' for method ' . $method->get('name') . ' does not implement the WebhookGatewayInterface; can\'t process webhook.', comTransactionLog::SOURCE_WEBHOOK);
            return new Response(
                503,
                '<h1>Error</h1><p>Payment gateway does not support webhook notifications.</p>',
                'gateway_not_supported'
            );
        }

        // Load the order
        $order = $transaction->getOrder();
        if (!($order instanceof comOrder)) {
            $transaction->log('Transaction appears to be missing an order reference', comTransactionLog::SOURCE_WEBHOOK);
            return new Response(
                404,
                '<h1>Error</h1><p>The order related to the transaction cannot be found.</p>',
                'order_not_found'
            );
        }

        $this->commerce->setWorkingContext($order->get('context'), true);

        // Filter some of the provided data to not pollute requests
        if (array_key_exists('transaction', $data)) {
            unset($data['transaction']);
        }
        if (array_key_exists('ctx', $data)) {
            unset($data['ctx']);
        }

        // Attempt to get a processing lock. Return early if it fails.
        if (!$this->getLock($order)) {
            $transaction->log('Incoming webhook attempted, but failed, to get an order processing lock. The order may already be processing from a user-initiated request.', comTransactionLog::SOURCE_WEBHOOK);
            $order->log('commerce.log.webhook_failed_getting_lock', false, [
                'transaction' => $transaction->get('id'),
            ]);
            return new Response(
                409,
                '<h1>Error</h1><p>Unable to get an order lock, the order is already marked as processing.</p>',
                'no_order_lock'
            );
        }

        // Reload data after getting lock to make sure we have latest in-memory state
        $order = $this->adapter->getObject(comOrder::class, ['id' => $order->get('id')]);
        $transaction = $this->adapter->getObject(comTransaction::class, ['id' => $transaction->get('id')]);

        // Attempt the transaction notification
        try {
            $transaction->log('Incoming webhook notification for transaction', comTransactionLog::SOURCE_WEBHOOK, ['data' => json_encode($data)]);
            $result = $gateway->webhook($transaction, $data);
        }
        // Exceptions happen for invalid payments - if a signature doesn't match or the payment doesn't exist, it throws an exception, and the transaction is failed.
        // We don't make this fail the transaction; if a payment failed, a valid transaction object still needs to be returned
        catch (TransactionException $e) {
            if ($this->logging) {
                $this->adapter->log(1, 'Received error running webhook handler for ' . $transactionId . ' with method ' . $method->get('name') . '; caught exception: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
            }
            $transaction->log('TransactionException running webhook: ' . $e->getMessage(), comTransactionLog::SOURCE_WEBHOOK, [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $order->releaseProcessLock();

            return new Response(
                400,
                '<h1>Error</h1><p>The webhook request is invalid.</p>',
                'webhook_exception'
            );
        }

        // Update data for the transaction
        $transaction->set('reference', $result->getPaymentReference());
        $transaction->setProperties($result->getExtraInformation());
        if ($result instanceof AuthorizedTransactionInterface) {
            $expires = $result->getAuthorizationExpiration();
            $transaction->set('amount_authorized', $result->getAmountAuthorized());
            $transaction->set('amount_authorized_expires', $expires ? $expires->getTimestamp() : 0);
            $transaction->set('amount_chargeable', $result->getAmountChargeable());
            $transaction->set('amount_charged', $result->getAmountCharged());
        }
        $transaction->save();

        // If we're here; that means we have a valid transaction. Now we need to check its status.
        // In each block we check to make sure the comTransaction doesn't already have the same status, in case of
        // duplicate requests or both sync and async confirmation
        if ($result->isPaid()) {
            if (!$transaction->isCompleted()) {
                $transaction->log('Webhook indicates payment was successful; updating transaction record.', comTransactionLog::SOURCE_WEBHOOK);
                $transaction->markCompleted();
                $order->calculate();
                if ($order->isPaid() || $order->isAuthorized()) {
                    $order->triggerPaidStatusChange();
                }
            } else {
                $transaction->log('Webhook indicates payment was successful; transaction already marked as such.', comTransactionLog::SOURCE_WEBHOOK);
            }
        } elseif ($result instanceof AuthorizedTransactionInterface && $result->isAuthorized()) {
            $transaction->log('Webhook indicates successful authorization.', comTransactionLog::SOURCE_WEBHOOK);
            $transaction->markAuthorized();
            $transaction->save();
            $order->calculate();
            if ($order->isPaid() || $order->isAuthorized()) {
                $order->triggerPaidStatusChange();
            }
        } elseif ($result->isAwaitingConfirmation()) {
            if (!$transaction->isProcessing()) {
                $transaction->log('Webhook indicates payment is awaiting confirmation; updating transaction record.', comTransactionLog::SOURCE_WEBHOOK);
                $transaction->markProcessing();
            } else {
                $transaction->log('Webhook indicates payment is awaiting confirmation; transaction already marked as such.', comTransactionLog::SOURCE_WEBHOOK);
            }
        } elseif ($result->isCancelled()) {
            if (!$transaction->isCancelled()) {
                $transaction->log('Webhook indicates payment is cancelled; updating transaction record.', comTransactionLog::SOURCE_WEBHOOK);
                $transaction->markCancelled();
                $order->log('commerce.log.cancelled_transaction', false, [
                    'method' => $method->get('id'),
                    'method_name' => $method->get('name'),
                    'transaction' => $transaction->get('id')
                ]);
                $order->calculate();
            } else {
                $transaction->log('Webhook indicates payment is cancelled; transaction already marked as such.', comTransactionLog::SOURCE_WEBHOOK);
            }
        } elseif ($result->isFailed()) {
            if (!$transaction->isFailed()) {
                $transaction->log('Webhook indicates payment failed; updating transaction record.', comTransactionLog::SOURCE_WEBHOOK);
                $transaction->markFailed($result->getErrorMessage());
                $order->calculate();
                $order->log('commerce.log.failed_transaction', false, [
                    'method' => $method->get('id'),
                    'method_name' => $method->get('name'),
                    'transaction' => $transaction->get('id'),
                    'message' => $result->getErrorMessage()
                ]);
            } else {
                $transaction->log('Webhook indicates payment failed; transaction already marked as such.', comTransactionLog::SOURCE_WEBHOOK);
            }

            // We always allow the log through for a failed transaction
            if ($this->logging) {
                $this->adapter->log(1, 'Error verifying ' . $method->get('name') . ' transaction #' . $transaction->get('id') . ' (from webhook) with message ' . $result->getErrorMessage() . '. Data: ' . print_r($result->getData(), true));
            }
        }

        $order->releaseProcessLock();

        // If the transaction implements the right interface, we grab the response from that
        if ($result instanceof WebhookTransactionInterface) {
            $code = $result->getWebhookResponseCode();
            $transaction->log('Responding to webhook request with status ' . $code, comTransactionLog::SOURCE_WEBHOOK);
            return new Response(
                $code,
                $result->getWebhookResponse(),
                'success'
            );
        }

        // As a fallback, we define a generic 200 OK response
        $transaction->log('Responding to webhook request with generic status 200 ', comTransactionLog::SOURCE_WEBHOOK);
        http_response_code(200);
        return new Response(
            200,
            '<h1>OK</h1><p>Notification received.</p>',
            'success_generic'
        );
    }

    /**
     * @return comTransaction|false
     */
    public function identifyTransaction()
    {
        $transactionId = (isset($_GET['transaction']) && is_numeric($_GET['transaction'])) ? (int)$_GET['transaction'] : 0;
        if ($transactionId > 0) {
            /** @var comTransaction $transaction */
            $transaction = $this->adapter->getObject('comTransaction', [
                'id' => $transactionId,
                'test' => $this->commerce->isTestMode(),
            ]);
            if ($transaction instanceof comTransaction) {
                return $transaction;
            }
        }

        $methodId = (isset($_GET['method']) && is_numeric($_GET['method'])) ? (int)$_GET['method'] : 0;
        if ($methodId > 0) {
            $method = $this->adapter->getObject('comPaymentMethod', [
                'id' => $methodId,
                'enabled_in_' . ($this->commerce->isTestMode() ? 'test' : 'live') => true,
            ]);
            if (
                $method instanceof comPaymentMethod
                && ($gateway = $method->getGatewayInstance())
                && ($gateway instanceof SharedWebhookGatewayInterface)
            ) {
                return $gateway->identifyWebhookTransaction();
            }
        }

        return false;
    }

    /**
     * Tries to get a process lock for up to 7 seconds.
     *
     * @param comOrder $order
     * @return bool
     */
    private function getLock(comOrder $order): bool
    {
        $attempts = 7;
        while ($attempts > 0) {
            if ($order->getProcessLock()) {
                return true;
            }
            sleep(1);
            $attempts--;
        }

        return false;
    }
}
