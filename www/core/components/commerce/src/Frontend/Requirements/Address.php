<?php

namespace modmore\Commerce\Frontend\Requirements;

class Address extends Requirement
{
    public function isMet(\comOrder $order)
    {
        $address = $order->getBillingAddress();
        return $address instanceof \comOrderAddress;
    }
}
