<?php

namespace modmore\Commerce\Pricing\PriceType;

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeDataException;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\PriceType\Interfaces\ItemPriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\TimeBoundPriceTypeInterface;

final class Sale implements PriceTypeInterface, ItemPriceTypeInterface, TimeBoundPriceTypeInterface
{
    /** @var \DateTime|null */
    private $from;

    /** @var \DateTime|null */
    private $until;

    /** @var PriceInterface */
    private $price;

    /**
     * Sale constructor.
     * @param PriceInterface $price
     * @param \DateTime|null $from
     * @param \DateTime|null $until
     */
    public function __construct(PriceInterface $price, \DateTime $from = null, \DateTime $until = null)
    {
        $this->price = $price;
        $this->from = $from;
        $this->until = $until;
    }

    /**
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

        return $this->price;
    }

    /**
     * @return PriceInterface
     */
    public function getPrice()
    {
        return $this->price;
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

    public function serialize()
    {
        return json_encode([
            'from' => $this->from ? $this->from->getTimestamp() : null,
            'until' => $this->until ? $this->until->getTimestamp() : null,
            'amount' => $this->price->getInteger(),
        ]);
    }

    public static function unserialize(\comCurrency $currency, $data)
    {
        $details = json_decode($data, true);
        if (!is_array($details)) {
            throw new InvalidPriceTypeDataException('Could not decode JSON "' . $data . '" for Sale Price Type');
        }

        $amount = array_key_exists('amount', $details) ? (int)$details['amount'] : 0;
        $price = new Price($currency, $amount);

        $from = null;
        if (array_key_exists('from', $details) && is_numeric($details['from'])) {
            $from = new \DateTime('@' . $details['from']);
        }

        $until = null;
        if (array_key_exists('until', $details) && is_numeric($details['until'])) {
            $until = new \DateTime('@' . $details['until']);
        }

        return new static($price, $from, $until);
    }

    public static function getTitle()
    {
        return 'commerce.price_type.sale';
    }

    public static function getFields(\Commerce $commerce)
    {
        return [
            [
                'name' => 'amount',
                'type' => 'currency'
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
            'price' => $this->price,
            'from' => $this->from,
            'until' => $this->until
        ];
    }
}
