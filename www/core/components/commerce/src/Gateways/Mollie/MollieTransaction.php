<?php

namespace modmore\Commerce\Gateways\Mollie;

use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Gateways\Interfaces\RedirectTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;
use Mollie\Api\Resources\Payment;

class MollieTransaction implements TransactionInterface, WebhookTransactionInterface, RedirectTransactionInterface
{
    /**
     * @var Payment
     */
    private $payment;
    /**
     * @var AdapterInterface
     */
    private $adapter;

    public function __construct(AdapterInterface $adapter, Payment $payment)
    {
        $this->payment = $payment;
        $this->adapter = $adapter;
    }

    /**
     * Indicate if the transaction requires the customer to be redirected off-site.
     *
     * @return bool
     */
    public function isRedirect()
    {
        return !empty($this->getRedirectUrl());
    }

    /**
     * @return string Either GET or POST
     */
    public function getRedirectMethod()
    {
        return 'GET';
    }

    /**
     * Return the fully qualified URL to redirect the customer to.
     *
     * @return string
     */
    public function getRedirectUrl()
    {
        return $this->payment->getCheckoutUrl();
    }

    /**
     * Return the redirect data as a key => value array, when the redirectMethod is POST.
     *
     * @return array
     */
    public function getRedirectData()
    {
        return [];
    }

    /**
     * Indicate if the transaction was paid
     *
     * @return bool
     */
    public function isPaid()
    {
        return $this->payment->isPaid();
    }

    /**
     * Indicate if a transaction is waiting for confirmation/cancellation/failure. This is the case when a payment
     * is handled off-site, offline, or asynchronously in another why.
     *
     * When a transaction is marked as awaiting confirmation, a special page is shown when the customer returns
     * to the checkout.
     *
     * If the payment is a redirect (@return bool
     * @see WebhookTransactionInterface), the payment pending page will offer the
     * customer to return to the redirectUrl.
     *
     */
    public function isAwaitingConfirmation()
    {
        return $this->payment->isOpen()
            || $this->payment->isPending()
            || $this->payment->isAuthorized(); // @todo implement auth/capture flow
    }

    /**
     * Indicate if the payment has failed.
     *
     * @return bool
     * @see TransactionInterface::getExtraInformation()
     */
    public function isFailed()
    {
        return $this->payment->isFailed() || $this->payment->isExpired();
    }

    /**
     * Indicate if the payment was cancelled by the user (or possibly merchant); which is a separate scenario
     * from a payment that failed.
     *
     * @return bool
     */
    public function isCancelled()
    {
        return $this->payment->isCanceled();
    }

    /**
     * If an error happened, return the error message.
     *
     * @return string
     */
    public function getErrorMessage()
    {
        if (isset($this->payment->details->failureReason)) {
            return $this->payment->details->failureReason;
        }
        if ($this->payment->isExpired()) {
            return $this->adapter->lexicon('commerce.gateway.mollie.expired');
        }
        return '';
    }

    /**
     * Return the (payment providers') reference for this order. Treated as a string.
     *
     * @return string
     */
    public function getPaymentReference()
    {
        return $this->payment->id;
    }

    /**
     * Return a key => value array of transaction information that should be made available to merchant users
     * in the dashboard.
     *
     * @return array
     */
    public function getExtraInformation()
    {
        $return = [
            'method' => $this->payment->method,
            'mode' => $this->payment->mode,
            'profileId' => $this->payment->profileId,
        ];

        $details = $this->payment->details;
        switch ($this->payment->method) {
            case 'banktransfer':
            case 'ideal':
            case 'belfius':
            case 'directdebit':
            case 'inghomepay':
            case 'kbc':
            case 'sofort':
                if (isset($details->transferReference)) {
                    $return['reference'] = $details->transferReference;
                }
                $return['customer_name'] = $details->consumerName;
                $return['customer_account'] = $details->consumerAccount;
                $return['customer_bic'] = $details->consumerBic;
                break;

            case 'creditcard':
                $return['customer_name'] = $details->cardHolder;
                $return['creditcard'] = $details->cardNumber;
                $return['creditcard_brand'] = $details->cardLabel;
                $return['creditcard_security'] = $details->cardSecurity;
                $return['country'] = $details->cardCountryCode;
                if (isset($details->wallet)) {
                    $return['wallet'] = $details->wallet;
                }
                break;

            case 'giftcard':
                $return['voucher'] = $details->voucherNumber;
                if (isset($details->remainderAmount)) {
                    $return['voucher_remainder'] = $details->remainderAmount->value;
                    $return['voucher_remainder_method'] = $details->remainderMethod;
                }
                break;

            case 'bancontact':
                $return['creditcard'] = $details->cardNumber;
                $return['customer_name'] = $details->consumerName;
                $return['customer_account'] = $details->consumerAccount;
                $return['customer_bic'] = $details->consumerBic;
                break;

            case 'paypal':
                $return['customer_name'] = $details->consumerName;
                $return['paypal_account'] = $details->consumerAccount;
                $return['paypal_reference'] = $details->paypalReference;
                break;

            case 'paysafecard':
                $return['reference'] = $details->customerReference;
                break;
        }

        return $return;
    }

    /**
     * Return an array of all (raw) transaction data, for debugging purposes.
     *
     * @return array
     */
    public function getData()
    {
        return json_decode(json_encode($this->payment), true);
    }

    /**
     * Return the response that the webhook needs. Whether that indicates success or failure depends on the
     * transaction and the required logic, and typically relies on the webhook being handled or not.
     *
     * @return string
     */
    public function getWebhookResponse()
    {
        return 'OK';
    }

    /**
     * Return the integer response code (e.g. 200, 404) to use in the response to the webhook.
     *
     * @return int
     */
    public function getWebhookResponseCode()
    {
        return 200;
    }
}
