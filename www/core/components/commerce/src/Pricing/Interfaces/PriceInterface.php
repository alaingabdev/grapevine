<?php

namespace modmore\Commerce\Pricing\Interfaces;

interface PriceInterface
{
    public function __construct(\comCurrency $currency, $amount, PriceInterface $previousPrice = null);

    /**
     * Returns the price formatted through the currency configuration
     *
     * @return string
     */
    public function format();

    /**
     * Return the price as an integer, in the smallest subunit (e.g. cents)
     *
     * @return int
     */
    public function getInteger();

    /**
     * Returns the currency for the price
     *
     * @return \comCurrency
     */
    public function getCurrency();

    /**
     * Indicates (true/false) if this price is different from the regular price and has a regular price.
     *
     * @return bool
     */
    public function hasPreviousPrice();

    /**
     * When this returns another PriceInterface instance, this price represents a discounted/sale price.
     *
     * @return PriceInterface|null
     */
    public function getPreviousPrice();

    /**
     * Allows you to set a regular price after the price was already instantiated.
     *
     * @param PriceInterface $regularPrice
     * @return void
     */
    public function setPreviousPrice(PriceInterface $regularPrice);

    /**
     * Optionally, allows you to define until a certain price is valid.
     *
     * @param \DateTime $until
     * @return void
     */
    public function setValidUntil(\DateTime $until);

    /**
     * When set, this will return the DateTime until which the price is valid.
     *
     * @return null|\DateTime
     */
    public function getValidUntil();
}
