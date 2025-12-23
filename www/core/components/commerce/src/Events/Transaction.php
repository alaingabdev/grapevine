<?php

namespace modmore\Commerce\Events;

use comTransaction;
use modmore\Commerce\Dispatcher\Event;

/**
 * Transaction related events.
 *
 * @package modmore\Commerce\Events
 */
class Transaction extends Event
{
    /**
     * @var comTransaction
     */
    private $transaction;

    public function __construct(comTransaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * @return comTransaction
     */
    public function getTransaction(): comTransaction
    {
        return $this->transaction;
    }
}
