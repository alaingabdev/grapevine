<?php

namespace modmore\Commerce\Events\Admin;

/**
 * The OrderActions event is used for the list of actions in the full order view and order grid actions dropdown.
 *
 * @package modmore\Commerce\Events
 */
class ShipmentActions extends Actions
{
    protected $shipment;

    public function __construct(array $actions, \comOrderShipment $shipment)
    {
        $this->actions = $actions;
        $this->shipment = $shipment;
    }

    /**
     * @return \comOrderShipment
     */
    public function getOrderShipment()
    {
        return $this->shipment;
    }
}
