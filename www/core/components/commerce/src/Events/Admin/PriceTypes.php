<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use modmore\Commerce\Services\ClassUtility;
use modmore\Commerce\Dispatcher\Event;

/**
 * Used for registering price types.
 */
final class PriceTypes extends Event
{
    protected $priceTypes = [];

    public function addPriceType($class)
    {
        if (!ClassUtility::implementsInterface($class, PriceTypeInterface::class)) {
            return false;
        }
        $this->priceTypes[] = $class;
        return true;
    }

    public function getPriceTypes()
    {
        return $this->priceTypes;
    }
}
