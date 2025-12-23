<?php

namespace modmore\Commerce\Pricing\PriceType\Interfaces;

use modmore\Commerce\Pricing\Interfaces\PriceInterface;

interface ItemPriceTypeInterface extends PriceTypeInterface
{
    /**
     * @param \comOrderItem $item
     * @return PriceInterface|false
     */
    public function getPriceForItem(\comOrderItem $item);
}
