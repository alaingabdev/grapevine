<?php

namespace modmore\Commerce\Pricing;

use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\ItemPriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\TimeBoundPriceTypeInterface;

final class ProductPricing extends Pricing implements ItemPricingInterface
{
    /**
     * @param \comOrderItem $item
     * @return PriceInterface
     */
    public function getPriceForItem(\comOrderItem $item)
    {
        $best = $regular = $this->getRegularPrice();
        $bestType = null;
        $bestValue = $best->getInteger();

        foreach ($this->getPriceTypes() as $type) {
            // Only PriceTypes that implement the ItemPriceTypeInterface may pass
            if (!($type instanceof ItemPriceTypeInterface)) {
                continue;
            }
            $price = $type->getPriceForItem($item);
            if (!($price instanceof PriceInterface)) {
                continue;
            }

            $amount = $price->getInteger();
            if ($amount < $bestValue) {
                $best = $price;
                $bestType = $type;
                $bestValue = $amount;
            }
        }

        if ($bestType instanceof TimeBoundPriceTypeInterface) {
            $until = $bestType->getUntilDate();
            if ($until instanceof \DateTime) {
                $best->setValidUntil($until);
            }
        }


        if (!$best->hasPreviousPrice() && $best->getInteger() < $regular->getInteger()) {
            $best->setPreviousPrice($regular);
        }

        return $best;
    }
}
