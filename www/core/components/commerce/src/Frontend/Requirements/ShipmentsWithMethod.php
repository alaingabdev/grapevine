<?php

namespace modmore\Commerce\Frontend\Requirements;

class ShipmentsWithMethod extends Requirement
{
    public function isMet(\comOrder $order)
    {
        $shipments = $order->getShipments();

        // Always fail if we don't have any shipments
        if (count($shipments) === 0) {
            return false;
        }

        // Check each shipment for a valid shipping method and that the method is available for the shipment
        foreach ($shipments as $shipment) {
            $method = $shipment->getShippingMethod();
            if (!$method || !$method->isAvailableForShipment($shipment)) {
                return false;
            }
        }
        return true;
    }
}
