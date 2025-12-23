<?php

namespace modmore\Commerce\Pricing\PriceType\Interfaces;

use modmore\Commerce\Pricing\Interfaces\PriceInterface;

interface RelativePriceTypeInterface extends PriceTypeInterface
{
    /**
     * Called when a PriceType is added to a PricingInterface, this provides the regular price
     * that is set. There is no guarantee that the price is > 0, or that this method is called
     * when a PriceType is interacted with in a different type.
     *
     * The typical use case is prices that are relative (e.g. a 20% discount).
     *
     * @param PriceInterface $price
     * @return void
     */
    public function setRegularPrice(PriceInterface $price);

    /**
     * Returns the regular price, when set.
     *
     * @return null|PriceInterface
     */
    public function getRegularPrice();
}
