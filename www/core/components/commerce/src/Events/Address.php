<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * The Address event container is for events that are related to addresses on an order, and it has a reference to
 * the comOrderAddress object. The comAddress record is available via getAddress(), and the order via getOrder().
 *
 * If an event is related to a specific item in the order, see modmore\Commerce\Events\OrderItem.
 *
 * @package modmore\Commerce\Events
 */
class Address extends Event
{
    protected $address;

    public function __construct(\comOrderAddress $address)
    {
        $this->address = $address;
    }

    public function getOrderAddress()
    {
        return $this->address;
    }

    public function getOrder()
    {
        return $this->address->getOrder();
    }

    public function getType()
    {
        return $this->address->get('type');
    }
}
