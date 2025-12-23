<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * Class Order
 *
 * The Order event container is for events that are directly related to an order, and it has a reference to the comOrder
 * object that was affected.
 *
 * If an event is related to a specific item in the order, see modmore\Commerce\Events\OrderItem.
 *
 * @package modmore\Commerce\Events
 */
class Order extends Event
{
    protected $order;

    public function __construct(\comOrder $order)
    {
        $this->order = $order;
    }

    public function getOrder()
    {
        return $this->order;
    }
}
