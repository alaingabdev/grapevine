<?php

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\ProductPricing;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comProductMatrixColumn extends comSimpleObject
{
    public static $translatableFields = ['name', 'description'];

    public function toArray($keyPrefix = '', $rawValues = false, $excludeLazy = false, $includeRelated = false)
    {
        $array = parent::toArray($keyPrefix, $rawValues, $excludeLazy, $includeRelated);
        if (!$rawValues) {
            $currentCurrency = $this->commerce->getOption('commerce.currency');
            if ($currency = $this->commerce->getCurrency($currentCurrency)) {
                $pricing = $this->getPricing($currency);
                $regularPrice = $pricing->getRegularPrice();
                $array[$keyPrefix . 'pricing_regular'] = $regularPrice->getInteger();
                $array[$keyPrefix . 'pricing_regular_formatted'] = $regularPrice->format();
            }
        }
        return $array;
    }

    /**
     * @param comCurrency $currency
     * @return ItemPricingInterface
     */
    final public function getPricing(comCurrency $currency): ItemPricingInterface
    {
        $raw = $this->get('pricing');
        $raw = json_decode($raw, true) ?: [];
        $currencyCode = $currency->get('alpha_code');

        $instance = null;
        if (array_key_exists($currencyCode, $raw)) {
            try {
                $instance = ProductPricing::unserialize(
                    $currency,
                    $raw[$currencyCode]
                );
            } catch (InvalidPriceTypeException $e) {
                $this->adapter->log(1, 'Could not create Pricing instance for comProductMatrixColumn ' . $this->get('id') . ' with currency ' . $currencyCode . ', received ' . get_class($e) . ' with message: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
            }
        }

        // Fall back to the old price_change if we couldn't get any existing pricing
        if (!($instance instanceof ItemPricingInterface)) {
            $legacyPrice = $this->get('price_change');
            $newPrice = new Price($currency, $legacyPrice);
            $instance = new ProductPricing($currency, $newPrice);
        }

        return $instance;
    }
}
