<?php

namespace modmore\Commerce\Frontend\Steps;

use comPaymentMethod;
use comTransaction;
use comTransactionLog;
use modmore\Commerce\Frontend\Requirements\Address as AddressReq;
use modmore\Commerce\Frontend\Requirements\ConceptOrder;
use modmore\Commerce\Frontend\Requirements\ShipmentsWithMethod;
use modmore\Commerce\Frontend\Requirements\UserOrGuest;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\ConditionallyAvailableGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\RedirectTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;

class Payment extends Step
{
    protected $template = 'frontend/checkout/payment-method.twig';

    protected function loadRequirements()
    {
        return [
            new ConceptOrder(),
            new UserOrGuest(),
            new AddressReq(),
            new ShipmentsWithMethod(),
        ];
    }

    public function process(array $data = array())
    {
        /**
         * Handle returning to the payment step with a transaction ID, e.g. when returning from a payment gateway
         */
        if (array_key_exists('transaction', $data) && is_numeric($data['transaction'])) {
            if (array_key_exists('cancel_transaction', $data)) {
                $this->cancelTransaction($data['transaction']);
            } else {
                $this->verifyTransaction($data['transaction'], $data);
            }
        }


        /**
         * Handle pending transactions, for example transactions with Bitcoin or Debit transfers that take
         * more than a few seconds to complete
         */
        elseif ($transaction = $this->order->getCurrentTransaction()) {
            $this->checkTransaction($transaction, $data);
        }

        /**
         * Handle selecting a payment gateway.
         */
        elseif (
            array_key_exists('choose_payment_method', $data)
            && is_numeric($data['choose_payment_method'])
        ) {
            $methodId = (int)$data['choose_payment_method'];
            /** @var comPaymentMethod $method */
            $method = $this->adapter->getObject('comPaymentMethod', $methodId);
            if ($method && $method->isAvailableForOrder($this->order)) {
                if (
                    array_key_exists('payment_method', $data)
                    && is_array($data['payment_method'])
                    && array_key_exists($methodId, $data['payment_method'])
                    && is_array($data['payment_method'][$methodId])
                ) {
                    $data = $data['payment_method'][$methodId];
                }
                $this->setPaymentMethod($method, $data);
            }
        }

        /**
         * If the order is already paid (total_due === 0), we can redirect the user to the next step
         * which is going to be a confirmation or thank you page. This allows orders with a 100% discount
         * or only free products (e.g. a give away) to be processed normally, and also accounts for gateways
         * that are already confirmed before the request to this page.
         */
        elseif ($this->order->isPaid() || $this->order->isAuthorized()) {
            if ($this->order->get('total') === 0) {
                $this->response->setMessage($this->adapter->lexicon('commerce.free_order_no_payment_needed'));
            }

            $attempt = $data['_attempt'] ?? 0;
            if ($this->order->getProcessLock()) {
                $this->order->triggerPaidStatusChange();
                $this->response->setRedirect($this->checkout->getStepLink());
                $this->order->releaseProcessLock();
            } elseif ($attempt < 3) {
                sleep(1);
                $attempt++;
                $this->response->setRedirect($this->checkout->getStepLink() . '&_attempt=' . $attempt);
            }
        }

        if (!$this->response->getRedirect()) {
            $this->setPlaceholder('payment_methods', $this->getPaymentMethods());
        }
        // Output the result
        $this->checkout->output($this, $this->template);
    }

    public function setPaymentMethod(\comPaymentMethod $method, array $data = array())
    {
        $transaction = $method->initiateTransaction($this->order);
        if (!($transaction instanceof comTransaction)) {
            $this->response->addError($this->adapter->lexicon('commerce.save_error_creating_transaction'));
            return;
        }

        $transaction->log('Transaction initiated for ' . $transaction->get('amount_formatted') . ' (including ' . $transaction->get('fee_formatted') . ' fee) with payment method ' . $method->get('name'), comTransactionLog::SOURCE_CHECKOUT);
        $this->order->log('commerce.log.initiated_transaction', false, [
            'method' => $method->get('id'),
            'method_name' => $method->get('name'),
            'transaction' => $transaction->get('id')
        ]);

        $gateway = $method->getGatewayInstance();
        if (!($gateway instanceof GatewayInterface)) {
            $this->response->addError('Failed loading gateway; not a GatewayInterface instance');
            $this->order->log('Failed loading gateway; not a GatewayInterface instance');
            $transaction->markFailed('Gateway not a GatewayInterface instance');
            return;
        }

        $data = array_merge($data, [
            'returnUrl' => GatewayHelper::getReturnUrl($transaction),
            'cancelUrl' => GatewayHelper::getCancelUrl($transaction),
        ]);

        try {
            $result = $gateway->submit($transaction, $data);
        } catch (TransactionException $e) {
            $this->response->addError($this->adapter->lexicon('commerce.payment_exception'));
            $this->adapter->log(1, 'Received exception ' . get_class($e) . ' trying to pay order ' . $this->order->get('id') . ' with method ' . $method->get('id') . ' (' . $method->get('name') . '): ' . $e->getMessage() . '.' . $e->getTraceAsString(), '', '', $e->getFile(), $e->getLine());
            $transaction->log('Received exception ' . get_class($e) . ': ' . $e->getMessage(), comTransactionLog::SOURCE_CHECKOUT, ['trace' => $e->getTraceAsString(), 'file' => $e->getFile(), 'line' => $e->getLine()]);

            $transaction->setProperties([
                'error_code' => $e->getCode(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'error_trace' => $e->getTraceAsString(),
            ]);
            $transaction->markFailed($e->getMessage());

            $this->order->calculate();
            $this->order->log('commerce.log.failed_transaction', false, ['method' => $method->get('id'), 'method_name' => $method->get('name'), 'transaction' => $transaction->get('id'), 'message' => $e->getMessage()]);
            return;
        }

        $this->handleResult($method, $transaction, $result, true, $data);
    }

    public function cancelTransaction($id)
    {
        /** @var comTransaction $transaction */
        $transaction = $this->adapter->getObject('comTransaction', [
            'id' => (int)$id,
            'order' => $this->order->get('id'),
            'status:IN' => [comTransaction::STATUS_NEW, comTransaction::STATUS_PROCESSING]
        ]);

        if ($transaction && $method = $transaction->getMethod()) {
            $transaction->log('Customer cancelled transaction.', comTransactionLog::SOURCE_CHECKOUT);
            $transaction->markCancelled();
            $this->order->calculate();

            $this->response->setMessage($this->adapter->lexicon('commerce.transaction_cancelled', ['method' => $method->get('name')]));
            $this->order->log('commerce.log.cancelled_transaction', false, ['method' => $method->get('id'), 'method_name' => $method->get('name'), 'transaction' => $transaction->get('id')]);
        } else {
            $this->response->addError($this->adapter->lexicon('commerce.error_cancelling_transaction'));
        }
    }

    public function verifyTransaction($id, array $data = array())
    {
        /** @var comTransaction $transaction */
        $transaction = $this->adapter->getObject('comTransaction', [
            'id' => (int)$id,
            'order' => $this->order->get('id'),
        ]);

        if (!($transaction instanceof comTransaction)) {
            $this->response->addError($this->adapter->lexicon('commerce.error_loading_transaction'));

            return false;
        }

        return $this->checkTransaction($transaction, $data);
    }

    final public function checkTransaction(comTransaction $transaction, array $data = array())
    {
        $method = $transaction->getMethod();
        if (!$method) {
            $msg = $this->adapter->lexicon('commerce.error_verifying_transaction', [
                'name' => $method->get('name'),
                'message' => 'Payment Method not found.'
            ]);
            $this->response->setMessage($msg);
            $this->order->log($msg);
            return false;
        }

        $gateway = $method->getGatewayInstance();
        if (!($gateway instanceof GatewayInterface)) {
            $this->response->addError('Failed loading gateway; not a GatewayInterface instance');
            $this->order->log('Failed loading gateway; not a GatewayInterface instance');
            $transaction->markFailed('Gateway not a GatewayInterface instance');
            return false;
        }

        $transaction->log('Customer returned to checkout, verifying transaction', comTransactionLog::SOURCE_CHECKOUT);
        try {
            $result = $gateway->returned($transaction, $data);
        } catch (TransactionException $e) {
            $this->adapter->log(1, 'Error verifying payment with method ' . $method->get('name') . '; caught exception: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
            $this->response->addError($this->adapter->lexicon('commerce.payment_exception'));
            $this->order->log('commerce.log.failed_transaction', false, ['method' => $method->get('id'), 'method_name' => $method->get('name'), 'transaction' => $transaction->get('id'), 'message' => $e->getMessage()]);
            $transaction->log(get_class($e) . ': ' . $e->getMessage(), comTransactionLog::SOURCE_CHECKOUT, [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            $transaction->markFailed(get_class($e) . ': ' . $e->getMessage());
            return false;
        }

        return $this->handleResult($method, $transaction, $result, false, $data);
    }

    /**
     * Gets all payment methods
     *
     * @return array
     */
    public function getPaymentMethods()
    {
        $output = [];
        /** @var comPaymentMethod[] $methods */
        $c = $this->adapter->newQuery('comPaymentMethod');
        $c->sortby('sortorder');
        $c->sortby('name');
        $methods = $this->adapter->getCollection('comPaymentMethod', $c); //@todo cache this, wont change often

        foreach ($methods as $method) {
            // Skip if the payment method is not available based on configured availability rules
            if (!$method->isAvailableForOrder($this->order)) {
                continue;
            }

            // Skip if we can't get an instance of the gateway
            $gateway = $method->getGatewayInstance();
            if (!$gateway) {
                continue;
            }

            // Skip if the gateway can't be used for the current order
            if (
                $gateway instanceof ConditionallyAvailableGatewayInterface
                && !$gateway->isAvailableFor($this->order)
            ) {
                continue;
            }

            // Prepare rendering the payment option
            $methodOutput = $method->toArray();
            $methodOutput['name'] = $this->adapter->lexicon($methodOutput['name']) ?: $methodOutput['name'];
            $methodOutput['description'] = $this->adapter->lexicon($methodOutput['description']) ?: $methodOutput['description'];
            $methodOutput['price'] = $method->getPrice($this->order);
            $methodOutput['price_formatted'] = $method->formatValue($methodOutput['price'], 'financial');
            $methodOutput['total'] = $this->order->get('total') + $methodOutput['price'];
            $methodOutput['total_formatted'] = $method->formatValue($methodOutput['total'], 'financial');

            if ($gateway instanceof GatewayInterface) {
                try {
                    $methodOutput['gateway_form'] = $gateway->view($this->order);
                } catch (TransactionException $e) {
                    $this->order->log(get_class($e) . ' thrown by ' . get_class($gateway) . ' while attempting to render payment method ' . $method->get('id'));
                    $this->adapter->log(1, get_class($gateway) . ' threw TransactionException while view()ing the method: ' . $e->getMessage());
                    continue;
                }
            }
            $output[] = $methodOutput;
        }

        return $output;
    }

    /**
     * @param array $data
     * @param $transaction
     */
    private function showPendingTransaction(comTransaction $transaction, array $data = [])
    {
        if (array_key_exists('retry', $data) && $data['retry']) {
            $this->response->setRedirect($transaction->getProperty('redirectUrl'));
            $redirMethod = $transaction->getProperty('redirectMethod');
            if (in_array(strtoupper($redirMethod), ['GET', 'POST'], true)) {
                $this->response->setRedirectMethod($redirMethod);
            }
            $redirData = $transaction->getProperty('redirectData');
            if (is_array($redirData)) {
                $this->response->setRedirectData($redirData);
            }
        }
        $this->template = 'frontend/checkout/pending-transaction.twig';
        $this->setPlaceholder('transaction', $transaction->toArray());
        if ($method = $transaction->getMethod()) {
            $this->setPlaceholder('method', $method->toArray());
        }
    }

    /**
     * Handles the various transaction states that may occur; used both for submitting payment and verifying it.
     *
     * Returns TRUE when the result was handled, and FALSE when it could not be handled.
     *
     * @param comPaymentMethod $method
     * @param comTransaction $transaction
     * @param TransactionInterface $result
     * @param bool $isInitialSubmit
     * @param array $data
     * @return bool
     */
    final protected function handleResult(comPaymentMethod $method, comTransaction $transaction, TransactionInterface $result, bool $isInitialSubmit = true, array $data = []): bool
    {
        // Only allow processing when we can acquire a processing lock. This makes sure that a webhook
        // and customer returning simultaneously do not *both* process the transaction. Whichever is first,
        // gets to process the transaction and order. The other party has to wait.
        //
        // In the checkout, we use at most 3 consecutive redirects back to the checkout (counting with the
        // `_attempt` URL parameter) with a 1s delay in between.
        if (!$this->order->getProcessLock()) {
            // If attempts are set and larger than 3 and we still have no lock, halt the immediate redirects
            // and instead show the "your payment is pending" view to give the user feedback.
            // If this comes up a lot, processing the order may take a long time and should be optimized.
            if (isset($data['_attempt']) && $data['_attempt'] >= 3) {
                $transaction->log('Customer returned to checkout, but could not acquire processing lock after 3 tries; showing customer the transaction is pending.', comTransactionLog::SOURCE_CHECKOUT);
                $this->showPendingTransaction($transaction, $data);

                return true;
            }

            // Wait a second and then send a redirect, incrementing the `_attempt` URL parameter.
            $attempt = 1 + (int)($data['_attempt'] ?? 0);
            $transaction->log('Customer returned to checkout, but could not acquire processing lock; redirecting to checkout after 1s (attempt ' . $attempt . ')', comTransactionLog::SOURCE_CHECKOUT);
            $this->response->setRedirect(GatewayHelper::getReturnUrl($transaction) . '&_attempt=' . $attempt);
            sleep(1);
            return true;
        }

        // Reload data after getting lock to make sure we have latest in-memory state
        $this->order = $this->adapter->getObject(\comOrder::class, ['id' => $this->order->get('id')]);

        // Update stored data for the transaction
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

        // Paid? Great! Mark transaction as such, and redirect to the thank-you page.
        if ($result->isPaid()) {
            if ($isInitialSubmit) {
                $transaction->log('Transaction ' . $transaction->get('id') . ' is immediately confirmed', comTransactionLog::SOURCE_CHECKOUT);
            }
            $transaction->setProperties($result->getExtraInformation());
            $transaction->markCompleted();
            $transaction->save();

            $this->response->setMessage($this->adapter->lexicon('commerce.payment_received', ['name' => $method->get('name')]));
            $this->order->calculate();
            if ($this->order->isPaid() || $this->order->isAuthorized()) {
                $this->order->triggerPaidStatusChange();
            }
            $this->response->setRedirect($this->checkout->getStepLink());

            $this->order->releaseProcessLock();
            return true;
        }

        // Handle authorized transactions.
        if ($result instanceof AuthorizedTransactionInterface && $result->isAuthorized()) {
            if ($isInitialSubmit) {
                $transaction->log('Transaction created and immediately authorized.', comTransactionLog::SOURCE_CHECKOUT);
            }
            $transaction->markAuthorized();

            $transaction->save();
            $this->order->calculate();

            if ($this->order->isPaid() || $this->order->isAuthorized()) {
                $this->order->triggerPaidStatusChange();
            }

            $this->response->setMessage($this->adapter->lexicon('commerce.payment_authorized', ['name' => $method->get('name')]));
            $this->response->setRedirect($this->checkout->getStepLink());
            $this->order->releaseProcessLock();
            return true;
        }

        // Submitting the page, and we received a redirect? Send the customer off-site to complete payment.
        if ($isInitialSubmit && $result instanceof RedirectTransactionInterface && $result->isRedirect()) {
            $transaction->markProcessing();

            $url = $result->getRedirectUrl();
            $transaction->setProperty('redirectUrl', $url);
            $this->response->setRedirect($url);

            $redirMethod = $result->getRedirectMethod();
            $transaction->setProperty('redirectMethod', $redirMethod);
            $this->response->setRedirectMethod($redirMethod);

            $redirData = $result->getRedirectData();
            if (is_array($redirData)) {
                $transaction->setProperty('redirectData', $redirData);
                $this->response->setRedirectData($redirData);
            }

            $transaction->save();

            $transaction->log('Redirecting customer: ' . $redirMethod . ' ' . $url, comTransactionLog::SOURCE_CHECKOUT);
            $this->order->releaseProcessLock();
            return true;
        }

        // Are we waiting for confirmation, from an off-site or offline payment? Show the pending transaction view.
        if ($result->isAwaitingConfirmation()) {
            $transaction->markProcessing();

            $this->showPendingTransaction($transaction, $data); // this may include a [retry => 1] options to send the redirect again

            $transaction->log('Transaction still awaiting confirmation; showing customer the transaction is pending', comTransactionLog::SOURCE_CHECKOUT);
            $this->order->releaseProcessLock();
            return true;
        }

        // Was it cancelled? Mark transaction as such.
        if ($result->isCancelled()) {
            $transaction->markCancelled();
            $transaction->log('Transaction marked as cancelled by the payment provider.', comTransactionLog::SOURCE_CHECKOUT);

            $this->response->setMessage($this->adapter->lexicon(
                'commerce.transaction_cancelled',
                ['method' => $method->get('name')]
            ));
            $this->order->log('commerce.log.cancelled_transaction', false, [
                'method' => $method->get('id'),
                'method_name' => $method->get('name'),
                'transaction' => $transaction->get('id')
            ]);

            $this->order->releaseProcessLock();
            return true;
        }

        // Failed? Mark transaction as such.
        if ($result->isFailed()) {
            $transaction->log('Transaction failed', comTransactionLog::SOURCE_CHECKOUT);
            $transaction->markFailed($result->getErrorMessage());

            $errorKey = $isInitialSubmit ? 'commerce.error_creating_transaction' : 'commerce.error_verifying_transaction';
            $this->response->addError($this->adapter->lexicon($errorKey, ['name' => $method->get('name'), 'message' => $result->getErrorMessage()]));
            $this->adapter->log(1, 'Error creating/verifying ' . $method->get('name') . ' transaction #' . $transaction->get('id') . ' with message ' . $result->getErrorMessage() . '. Data: ' . print_r($result->getData(), true));

            $this->order->calculate();
            $this->order->log('commerce.log.failed_transaction', false, [
                'method' => $method->get('id'),
                'method_name' => $method->get('name'),
                'transaction' => $transaction->get('id'),
                'message' => $result->getErrorMessage()
            ]);

            $this->order->releaseProcessLock();
            return true;
        }

        // If we got here, the payment was neither successful, authorized, a redirect, pending, cancelled, nor failed.
        // This shouldn't really happen.
        // If it does, we show the user a message nonetheless.
        $transaction->log('Unexpected payment status encountered', comTransactionLog::SOURCE_CHECKOUT, ['transaction' => $result->getData()]);
        $this->response->addError('Unexpected payment status encountered.');
        $this->adapter->log(
            1,
            'Unexpected condition encountered in payment method ' . $method->get('name') . ' for transaction #' . $transaction->get('id') . '; transaction is not paid, awaiting confirmation, cancelled, nor failed... not sure what it is! This would usually indicate an issue in the payment gateway insuffuciently telling Commerce how to treat the payment. Message: ' . $result->getErrorMessage() . ' - Data: ' . print_r(
                $result->getData(),
                true
            )
        );

        $this->order->log('commerce.log.failed_transaction', false, [
            'method' => $method->get('id'),
            'method_name' => $method->get('name'),
            'transaction' => $transaction->get('id'),
            'message' => $result->getErrorMessage()
        ]);
        $this->order->releaseProcessLock();
        return false;
    }
}
