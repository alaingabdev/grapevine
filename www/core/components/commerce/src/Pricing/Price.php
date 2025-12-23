<?php

namespace modmore\Commerce\Pricing;

use modmore\Commerce\Pricing\Interfaces\LabelledPriceInterface;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;

final class Price implements LabelledPriceInterface
{
    /**
     * @var \comCurrency
     */
    private $currency;

    /**
     * @var int
     */
    private $amount;

    /**
     * @var PriceInterface|null
     */
    private $previousPrice;

    /** @var \DateTime|null */
    private $validUntil;

    private string $label = '';

    /**
     * Create a new instance of a Price. This is a single value object for a single price in a single currency.
     *
     * @param \comCurrency $currency The currency for the price.
     * @param int $amount The amount, in the smallest subunits (e.g. cents)
     * @param PriceInterface|null $previousPrice The old/regular/retail price, if any
     * @param string $label
     */
    public function __construct(\comCurrency $currency, $amount, PriceInterface $previousPrice = null)
    {
        $this->currency = $currency;
        $this->amount = (int)$amount;
        if ($previousPrice instanceof PriceInterface) {
            $this->previousPrice = $previousPrice;
        }
    }

    public function format()
    {
        return $this->currency->format($this->amount);
    }

    public function getInteger()
    {
        return $this->amount;
    }

    public function getCurrency()
    {
        return $this->currency;
    }

    public function hasPreviousPrice()
    {
        return $this->previousPrice instanceof PriceInterface;
    }

    public function getPreviousPrice()
    {
        return $this->previousPrice;
    }

    public function setPreviousPrice(PriceInterface $previousPrice)
    {
        $this->previousPrice = $previousPrice;
    }

    public function setValidUntil(\DateTime $until)
    {
        $this->validUntil = $until;
    }

    public function getValidUntil()
    {
        return $this->validUntil;
    }

    public function __debugInfo()
    {
        return [
            'currency' => $this->currency->toArray(),
            'amount' => $this->amount,
            'previousPrice' => $this->previousPrice,
            'validUntil' => $this->validUntil,
        ];
    }

    public function setLabel(string $label): void
    {
        $this->label = $label;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
