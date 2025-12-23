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
class RateProvider extends Event
{
    protected $providers = [];

    public function addProvider($class, $name)
    {
        if (!class_exists($class)) {
            return false;
        }
        $this->providers[$class] = $name;
        return true;
    }

    public function getProviders()
    {
        return $this->providers;
    }
}
