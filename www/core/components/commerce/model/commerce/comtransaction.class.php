<?php

use modmore\Commerce\Events\Transaction;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comTransaction extends comSimpleObject
{
    public const STATUS_UNKNOWN = 0;
    public const STATUS_FAILED = 1;
    public const STATUS_CANCELLED = 2;
    public const STATUS_NEW = 3;
    public const STATUS_PROCESSING = 4;
    public const STATUS_COMPLETED = 5;
    public const STATUS_AUTHORIZED = 6;

    protected ?comPaymentMethod $method = null;
    protected ?comOrder $_order = null;

    /**
     * Returns the Payment Method object (comPaymentMethod) for this transaction.
     *
     * @return comPaymentMethod|null
     */
    public function getMethod()
    {
        if (!$this->method) {
            $this->method = $this->adapter->getObject('comPaymentMethod', $this->get('method'));
        }
        return $this->method;
    }

    /**
     * @return comOrder|null
     */
    public function getOrder()
    {
        if ($this->_order) {
            return $this->_order;
        }
        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'id' => $this->get('order'),
        ]);
        $this->_order = $this->adapter->getObject('comOrder', $c);
        return $this->_order;
    }

    public function setMethod(comPaymentMethod $method)
    {
        if ($this->get('method') === $method->get('id')) {
            $this->method = $method;
        }
    }

    /**
     * True if the transaction failed.
     * @return bool
     */
    public function isFailed(): bool
    {
        return $this->get('status') === self::STATUS_FAILED;
    }

    /**
     * True if the transaction was cancelled by the user, or expired.
     * @return bool
     */
    public function isCancelled(): bool
    {
        return $this->get('status') === self::STATUS_CANCELLED;
    }

    /**
     * True if the transaction was either cancelled by the user or expired, or it failed for another reason.
     * @return bool
     */
    public function isCancelledOrFailed(): bool
    {
        return $this->get('status') < self::STATUS_NEW;
    }

    /**
     * True if the transaction is new, i.e. it hasn't begun processing yet and hasn't failed either.
     * @return bool
     */
    public function isDraft(): bool
    {
        return $this->get('status') === self::STATUS_NEW;
    }

    /**
     * True if the transaction was started and is waiting for a response.
     * @return bool
     */
    public function isProcessing(): bool
    {
        return $this->get('status') === self::STATUS_PROCESSING;
    }

    /**
     * True if the transaction was authorized for later capture
     * @return bool
     */
    public function isAuthorized(): bool
    {
        return $this->get('status') === self::STATUS_AUTHORIZED;
    }

    /**
     * True if the transaction was successfully completed.
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->get('status') === self::STATUS_COMPLETED;
    }

    final public function markCancelled(): void
    {
        $this->log('Transaction marked as cancelled', comTransactionLog::SOURCE_INTERNAL);
        $this->set('status', self::STATUS_CANCELLED);
        $this->set('updated_on', time());
        $this->save();
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_CANCELLED, new Transaction($this));
    }

    final public function markProcessing(): void
    {
        $this->log('Transaction marked as processing', comTransactionLog::SOURCE_INTERNAL);
        $this->set('status', self::STATUS_PROCESSING);
        $this->set('updated_on', time());
        $this->save();
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_PROCESSING, new Transaction($this));
    }

    final public function markFailed($errorMessage): void
    {
        $this->log('Transaction failed with message: ' . $errorMessage, comTransactionLog::SOURCE_INTERNAL);
        $this->set('status', self::STATUS_FAILED);
        $this->set('updated_on', time());
        $this->setProperty('error', $errorMessage);
        $this->save();
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_FAILED, new Transaction($this));
    }

    final public function markCompleted(): void
    {
        $this->log('Transaction marked as completed', comTransactionLog::SOURCE_INTERNAL);
        $this->set('status', self::STATUS_COMPLETED);
        $this->set('updated_on', time());
        $this->set('completed_on', time());
        $this->save();
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_COMPLETED, new Transaction($this));
    }

    public function markAuthorized(): void
    {
        $this->log('Transaction marked authorized', comTransactionLog::SOURCE_INTERNAL);
        $this->set('status', self::STATUS_AUTHORIZED);
        $this->save();
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_AUTHORIZED, new Transaction($this));
    }

    /**
     * Creates a log entry for the transaction; use this for marking notable events related to a payment (like a
     * received webhook, customer entering details, etc) - just don't add any confidential information.
     *
     * @param string $message Message, either the message itself or a lexicon key
     * @param string $source One of comTransactionLog::SOURCE_CHECKOUT, comTransactionLog::SOURCE_WEBHOOK or comTransactionLog::SOURCE_DASHBOARD
     * @param array $properties Optional array of properties to store along with the message, used in resolving lexicon messages
     * @param int $createdOn Optionally the unix timestamp for when the event happened, defaults to right now
     * @return void
     */
    final public function log(string $message, string $source, array $properties = array(), int $createdOn = 0): void
    {
        if ($this->isNew()) {
            $this->save();
        }

        $log = $this->adapter->newObject('comTransactionLog');
        $log->fromArray([
            'transaction' => $this->get('id'),
            'created_on' => $createdOn > 0 ? $createdOn : time(),
            'source' => $source,
            'message' => $message
        ]);
        if (!empty($properties)) {
            $log->setProperties($properties);
        }
        $log->save();
    }
}
