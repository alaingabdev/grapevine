<?php

namespace modmore\Commerce\Events\Cart;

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
class Item extends Event
{
    /** @var \comOrderItem  */
    protected $item;
    /** @var array  */
    protected $options;

    public function __construct(\comOrderItem $orderItem, array $options = array())
    {
        $this->item = $orderItem;
        $this->options = $options;
    }

    public function getItem()
    {
        return $this->item;
    }

    public function getOrder()
    {
        return $this->item->getOrder();
    }

    public function getOptions()
    {
        return $this->options;
    }

    public function getOption($key, $default = null)
    {
        if (array_key_exists($key, $this->options) || !empty($this->options[$key])) {
            return $this->options[$key];
        }
        return $default;
    }
}
