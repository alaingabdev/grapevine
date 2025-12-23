<?php

namespace modmore\Commerce\Events\Admin;

/**
 * Used for collection transaction-specific actions, e.g. as part of gateways or custom business actions.
 *
 * @package modmore\Commerce\Events
 */
class TransactionActions extends Actions
{
    protected $transaction;

    public function __construct(array $actions, \comTransaction $transaction)
    {
        $this->actions = $actions;
        $this->transaction = $transaction;
    }

    /**
     * @return \comTransaction
     */
    public function getTransaction(): \comTransaction
    {
        return $this->transaction;
    }
}
