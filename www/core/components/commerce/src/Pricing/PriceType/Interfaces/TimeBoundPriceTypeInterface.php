<?php

namespace modmore\Commerce\Pricing\PriceType\Interfaces;

/**
 * Used to describe a price type that has a certain time restriction.
 *
 * Interface TimeBoundPriceTypeInterface
 * @package modmore\Commerce\Pricing\PriceType\Interfaces
 */
interface TimeBoundPriceTypeInterface extends PriceTypeInterface
{
    /**
     * @return \DateTime|null
     */
    public function getFromDate();
    /**
     * @return \DateTime|null
     */
    public function getUntilDate();
}
