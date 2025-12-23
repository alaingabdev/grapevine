<?php

namespace modmore\Commerce\Frontend\Requirements;

class CompletedOrder extends Requirement
{
    public function isMet(\comOrder $order)
    {
        return ($order->isPaid() || $order->isAuthorized()) && $order->getState() === \comOrder::STATE_PROCESSING;
    }
}
