<?php

namespace modmore\Commerce\Gateways\Stripe\Card;

use DateTimeImmutable;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;
use Stripe\PaymentIntent;

class PaymentIntentTransaction implements TransactionInterface, WebhookTransactionInterface, AuthorizedTransactionInterface
{
    protected PaymentIntent $intent;

    public function __construct(PaymentIntent $intent)
    {
        $this->intent = $intent;
    }

    /**
     * Indicate if the transaction was paid. In the case of a Payment Intent, this is the case for a succeeded status.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return $this->intent->status === 'succeeded';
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
    public function isAwaitingConfirmation(): bool
    {
        return in_array($this->intent->status, [
            'requires_payment_method',
            'requires_confirmation',
            'requires_action',
            'processing',
//            'requires_capture', // @todo in the future, treat this as "isAuthorized"'
        ], true);
    }

    /**
     * Payment intents don't fail - they're just not successful yet or canceled.
     *
     * @return bool
     * @see TransactionInterface::getExtraInformation()
     */
    public function isFailed(): bool
    {
        return false;
    }

    /**
     * Typically payment intents can be fairly long-lived, but it can be canceled too.
     *
     * This doesn't happen when a **customer** cancels a transaction attempt.
     *
     * @return bool
     */
    public function isCancelled(): bool
    {
        return $this->intent->status === 'canceled';
    }

    /**
     * If an error happened, return the error message.
     *
     * @return string
     */
    public function getErrorMessage(): string
    {
        return $this->intent->last_payment_error->message ?? '';
    }

    /**
     * Return the (payment providers') reference for this order. Treated as a string.
     *
     * @return string
     */
    public function getPaymentReference(): string
    {
        return $this->intent->id;
    }

    /**
     * Return a key => value array of transaction information that should be made available to merchant users
     * in the dashboard.
     *
     * @return array
     */
    public function getExtraInformation(): array
    {
        return [
//            'stripe_intent_type' => 'payment_intent',
            'stripe_confirmation_method' => $this->intent->confirmation_method,
            'stripe_created' => date(DATE_ATOM, $this->intent->created),
            'stripe_payment_method' => $this->intent->payment_method,
        ];
    }

    /**
     * Return an array of all (raw) transaction data, for debugging purposes.
     *
     * @return array
     */
    public function getData(): array
    {
        return $this->intent->serializeParameters();
    }

    /**
     * Return the response that the webhook needs. Stripe doesn't require anything specific, so we return a simple OK.
     *
     * @return string
     */
    public function getWebhookResponse(): string
    {
        return 'OK';
    }

    /**
     * Return the integer response code (e.g. 200, 404) to use in the response to the webhook. As we managed
     * to process the webhook into a valid Transaction object, this is always a 200 OK.
     *
     * @return int
     */
    public function getWebhookResponseCode(): int
    {
        return 200;
    }

    public function isAuthorized(): bool
    {
        return $this->intent->status === 'requires_capture';
    }

    public function getAmountAuthorized(): int
    {
        return $this->intent->amount_capturable;
    }

    public function getAmountChargeable(): int
    {
        return $this->intent->amount_capturable;
    }

    public function getAuthorizationExpiration(): ?DateTimeImmutable
    {
        // we don't know
        return null;
    }

    public function isCapturable(): bool
    {
        return $this->intent->status === 'requires_capture';
    }

    public function getAmountCharged(): int
    {
        return $this->intent->amount_received;
    }
}
