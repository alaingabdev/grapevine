<?php

namespace modmore\Commerce\Pricing\Interfaces;

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;

interface PricingInterface
{
    /**
     * @param \comCurrency $currency
     * @param PriceInterface $regularPrice
     */
    public function __construct(\comCurrency $currency, PriceInterface $regularPrice);

    /**
     * @return PriceInterface
     */
    public function getRegularPrice();

    /**
     * @param PriceInterface $price
     * @return void
     */
    public function setRegularPrice(PriceInterface $price);

    /**
     * @return \comCurrency
     */
    public function getCurrency();

    /**
     * @param PriceTypeInterface $priceType
     * @return void
     */
    public function addPriceType(PriceTypeInterface $priceType);

    /**
     * @return PriceTypeInterface[]
     */
    public function getPriceTypes();

    /**
     * Unserialize an array data into a ready-to-use Pricing instance. $data contains the array that was returned
     * from the serialize() function.
     *
     * If it is not possible to unserialize the pricing because a PriceType is invalid, an InvalidPriceTypeException may be thrown.
     *
     * @param \comCurrency $currency
     * @param array $data
     * @return static
     * @throws InvalidPriceTypeException
     */
    public static function unserialize(\comCurrency $currency, array $data);

    /**
     * Serialize the Pricing instance to an array of primitives that can be encoded.
     *
     * @return array
     */
    public function serialize();
}
