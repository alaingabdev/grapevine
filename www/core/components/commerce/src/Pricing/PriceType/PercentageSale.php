<?php

namespace modmore\Commerce\Pricing\PriceType;

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeDataException;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\PriceType\Interfaces\ItemPriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\RelativePriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\TimeBoundPriceTypeInterface;

final class PercentageSale implements PriceTypeInterface, ItemPriceTypeInterface, RelativePriceTypeInterface, TimeBoundPriceTypeInterface
{
    /** @var null|PriceInterface */
    private $regularPrice;
    /** @var float  */
    private $discount;

    /** @var \DateTime|null */
    private $from;

    /** @var \DateTime|null */
    private $until;

    /**
     * Sale constructor.
     * @param float $discount THe percentage idscount
     * @param \DateTime|null $from
     * @param \DateTime|null $until
     */
    public function __construct($discount, \DateTime $from = null, \DateTime $until = null)
    {
        $this->discount = (float)number_format($discount, 2);
        $this->from = $from;
        $this->until = $until;
    }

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
    public function setRegularPrice(PriceInterface $price)
    {
        $this->regularPrice = $price;
    }

    /**
     * Checks if the sale price is available based on the time, and if so, returns the calculated price.
     *
     * @param \comOrderItem $item
     * @return PriceInterface|false
     */
    public function getPriceForItem(\comOrderItem $item)
    {
        $now = new \DateTime();
        if ($this->from && $this->from > $now) {
            return false;
        }

        if ($this->until && $this->until < $now) {
            return false;
        }

        return $this->getPrice($item->getCurrency());
    }

    /**
     * Returns the calculated price for this percentage discount sale price.
     *
     * If the regular price was not yet set (through $this->setRegularPrice), this returns false.
     *
     * @param \comCurrency $currency
     * @return bool|Price
     */
    public function getPrice(\comCurrency $currency)
    {
        // If we don't have a price yet, returning false indicates we can't use this rate
        if ($this->regularPrice === null) {
            return false;
        }

        $original = $this->regularPrice->getInteger();
        $factor = (100 - $this->discount) / 100;
        $calculated = (int)round($original * $factor, 0);

        return new Price($currency, $calculated);
    }

    /**
     * Returns the discount percentage as a flat.
     *
     * @return float
     */
    public function getDiscountPercentage()
    {
        return $this->discount;
    }

    /**
     * Gets the regular price, if set.
     *
     * @return PriceInterface|null
     */
    public function getRegularPrice()
    {
        return $this->regularPrice;
    }

    /**
     * @return \DateTime|null
     */
    public function getFromDate()
    {
        return $this->from;
    }

    /**
     * @return \DateTime|null
     */
    public function getUntilDate()
    {
        return $this->until;
    }

    /**
     * Returns a JSON encoded string that can be stored and used to re-create an instance of this price type.
     *
     * @return string
     */
    public function serialize()
    {
        return json_encode([
            'from' => $this->from ? $this->from->getTimestamp() : null,
            'until' => $this->until ? $this->until->getTimestamp() : null,
            'discount' => number_format($this->discount, 2),
        ]);
    }


    /**
     * Unserializes the provided JSON string into an instance of this price type.
     *
     * @param \comCurrency $currency
     * @param string $data
     * @return ItemPriceTypeInterface|PriceTypeInterface|RelativePriceTypeInterface|PercentageSale
     * @throws InvalidPriceTypeDataException
     */
    public static function unserialize(\comCurrency $currency, $data)
    {
        $details = json_decode($data, true);
        if (!is_array($details)) {
            throw new InvalidPriceTypeDataException('Could not decode JSON "' . $data . '" for Sale Price Type');
        }

        $discount = array_key_exists('discount', $details) ? round((float)$details['discount'], 2) : 0;

        $from = null;
        if (array_key_exists('from', $details) && is_numeric($details['from'])) {
            $from = new \DateTime('@' . $details['from']);
        }

        $until = null;
        if (array_key_exists('until', $details) && is_numeric($details['until'])) {
            $until = new \DateTime('@' . $details['until']);
        }

        return new static($discount, $from, $until);
    }

    public static function getTitle()
    {
        return 'commerce.price_type.percentage_sale';
    }

    public static function getFields(\Commerce $commerce)
    {
        return [
            [
                'name' => 'discount',
                'type' => 'percentage',
                'step' => 0.01,
                'min' => 0,
                'max' => 100,
            ],
            [
                'name' => 'from',
                'type' => 'datetime'
            ],
            [
                'name' => 'until',
                'type' => 'datetime'
            ],
        ];
    }

    public static function doFieldsRepeat()
    {
        return false;
    }

    public static function allowMultiple()
    {
        return true;
    }

    public function __debugInfo()
    {
        return [
            'regularPrice' => $this->regularPrice,
            'discount' => $this->discount,
            'from' => $this->from,
            'until' => $this->until
        ];
    }
}
