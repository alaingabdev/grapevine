<?php

namespace modmore\Commerce\Frontend\Requirements;

class NewOrder extends Requirement
{
    protected $requireItems;

    /**
     * Checks if an order is
     * NewOrder constructor.
     * @param bool $requireItems
     */
    public function __construct($requireItems = true)
    {
        $this->requireItems = $requireItems;
    }
    public function isMet(\comOrder $order)
    {
        return $order->getState() === \comOrder::STATE_CART;
    }
}
