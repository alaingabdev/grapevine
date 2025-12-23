<?php

namespace modmore\Commerce\Gateways\Interfaces;

use comTransaction;
use modmore\Commerce\Gateways\Exceptions\TransactionException;

interface WebhookGatewayInterface extends GatewayInterface
{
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
    public function webhook(comTransaction $transaction, array $data);
}
