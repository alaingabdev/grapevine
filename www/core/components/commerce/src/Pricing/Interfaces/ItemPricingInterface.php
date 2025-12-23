<?php

namespace modmore\Commerce\Pricing\Interfaces;

interface ItemPricingInterface extends PricingInterface
{
    /**
     * @param \comOrderItem $item
     * @return PriceInterface
     */
    public function getPriceForItem(\comOrderItem $item);
}
