<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * This event is used to collect the available gateways.
 *
 * @package modmore\Commerce\Events
 */
class Gateways extends Event
{
    protected $gateways = [];

    public function addGateway($class, $label)
    {
        if (!class_exists($class)) {
            return false;
        }
        $this->gateways[] = ['value' => $class, 'label' => $label];
        return true;
    }

    public function getGateways()
    {
        return $this->gateways;
    }
}
