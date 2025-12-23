<?php

namespace modmore\Commerce\Frontend\Requirements;

class ConceptOrder extends Requirement
{
    public function isMet(\comOrder $order)
    {
        // Don't allow session-based orders anymore at this point
        if ($order instanceof \comSessionCartOrder) {
            return false;
        }

        // Only orders that are in the cart state should be accepted
        if ($order->getState() !== \comOrder::STATE_CART) {
            return false;
        }

        // Make sure we have items in the cart
        if (count($order->getItems()) < 1) {
            return false;
        }
        return true;
    }
}
