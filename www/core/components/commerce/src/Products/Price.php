<?php

namespace modmore\Commerce\Products;

/**
 * @deprecated This has been replaced by a better Pricing implementation that is much better at contexts and price types. Will be removed in v1.3.
 *
 * @see \modmore\Commerce\Pricing\Interfaces\PricingInterface
 * @see \modmore\Commerce\Pricing\Pricing
 * @see \modmore\Commerce\Pricing\Interfaces\PriceInterface
 * @see \modmore\Commerce\Pricing\Price
 */
class Price
{
    /** @var \Commerce */
    protected $commerce;
    protected $currencies = array();
    protected $prices = array();

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
    }

    public function set($price, \comCurrency $currency)
    {
        $this->currencies[$currency->get('alpha_code')] = $currency;
        $this->prices[$currency->get('alpha_code')] = (int)$price;
    }

    /**
     * @return int
     */
    public function getDefaultPrice()
    {
        return (int)reset($this->prices);
    }

    /**
     * @param \comCurrency $currency
     * @return bool|int
     */
    public function getPriceForCurrency(\comCurrency $currency)
    {
        foreach ($this->prices as $currencyCode => $price) {
            if ($currencyCode === $currency->get('alpha_code')) {
                return $price;
            }
        }
        return $this->getDefaultPrice();
    }
}
