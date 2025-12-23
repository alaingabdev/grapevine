<?php

namespace modmore\Commerce\Events;

use comOrder;
use modmore\Commerce\Dispatcher\Event;

/**
 * The OrderPlaceholders event is used for adding additional placeholders when displaying order data.
 *
 * @package modmore\Commerce\Events
 */
class OrderPlaceholders extends Event
{
    /** @var array */
    protected $placeholders = array();
    /** @var comOrder  */
    protected $order;

    public function __construct(comOrder $order)
    {
        $this->order = $order;
    }

    /**
     * @param string $key
     * @param mixed $value
     */
    public function setPlaceholder(string $key, $value)
    {
        $this->placeholders[$key] = $value;
    }

    public function getPlaceholders(): array
    {
        return $this->placeholders;
    }

    /**
     * @return comOrder
     */
    public function getOrder(): comOrder
    {
        return $this->order;
    }
}
