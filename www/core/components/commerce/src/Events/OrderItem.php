<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * Class OrderItem
 *
 * The OrderItem event container contains a comOrderItem object, and is used for events that deal with
 * order items directly. For the relevant Order, use $orderItem->getOrder(), however keep in mind that it
 * can return false instead of a comOrder object as not all items are immediately tied to an order.
 *
 * @package modmore\Commerce\Events
 */
class OrderItem extends Event
{
    protected $item;

    public function __construct(\comOrderItem $orderItem)
    {
        $this->item = $orderItem;
    }

    public function getItem()
    {
        return $this->item;
    }

    public function getOrder()
    {
        return $this->item->getOrder();
    }
}
