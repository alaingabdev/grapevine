<?php

namespace modmore\Commerce\Gateways\Interfaces;

interface SharedWebhookGatewayInterface extends WebhookGatewayInterface
{
    /**
     * Used for gateways that use a single pre-defined webhook endpoint (which does not include the ?transaction=ID
     * parameter in the per-transaction URL) to identify the transaction from other information.
     *
     * This method should *not* submit/act on the transaction by itself; it should only return the appropriate
     * comTransaction record that the webhook belongs to.
     *
     * If no transaction can be found, the method should return false.
     *
     * For an example {@see Stripe::identifyWebhookTransaction}
     *
     * @return \comTransaction|false
     */
    public function identifyWebhookTransaction();
}
