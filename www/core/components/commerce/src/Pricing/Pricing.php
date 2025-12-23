<?php

namespace modmore\Commerce\Pricing;

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\Interfaces\PricingInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\RelativePriceTypeInterface;
use modmore\Commerce\Services\ClassUtility;

class Pricing implements PricingInterface
{
    /**
     * @var \comCurrency
     */
    private $currency;

    /**
     * @var PriceInterface
     */
    private $regularPrice;

    /**
     * @var PriceTypeInterface[]
     */
    private $priceTypes = [];

    public function __construct(\comCurrency $currency, PriceInterface $regularPrice)
    {
        $this->currency = $currency;
        $this->regularPrice = $regularPrice;
    }

    /**
     * @return PriceInterface
     */
    public function getRegularPrice()
    {
        return $this->regularPrice;
    }

    public function setRegularPrice(PriceInterface $price)
    {
        $this->regularPrice = $price;
    }

    /**
     * @return \comCurrency
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * @param PriceTypeInterface $priceType
     * @return void
     */
    public function addPriceType(PriceTypeInterface $priceType)
    {
        if ($priceType instanceof RelativePriceTypeInterface) {
            $priceType->setRegularPrice($this->getRegularPrice());
        }
        $this->priceTypes[] = $priceType;
    }

    /**
     * @return PriceTypeInterface[]
     */
    public function getPriceTypes()
    {
        return $this->priceTypes;
    }

    /**
     * Unserialize an array data into a ready-to-use Pricing instance. $data contains the array that was returned
     * from the serialize() function:
     *
     *      regular_price => 123,
     *      price_types => [
     *          [type => PriceTypeInterface, data => PriceTypeInterface->serialize()],
     *      ]
     *
     * If it is not possible to unserialize the pricing because a PriceType is invalid, an InvalidPriceTypeException may be thrown.
     *
     * @param \comCurrency $currency
     * @param array $data
     * @return static
     * @throws InvalidPriceTypeException
     */
    public static function unserialize(\comCurrency $currency, array $data)
    {
        $regularPrice = null;
        if (array_key_exists('regular_price', $data) && is_numeric($data['regular_price'])) {
            $regularPrice = new Price($currency, $data['regular_price']);
        } else {
            $regularPrice = new Price($currency, 0);
        }

        $pricing = new static($currency, $regularPrice);

        // If we don't have any prices, return the empty collection.
        if (!array_key_exists('price_types', $data) || count($data['price_types']) === 0) {
            return $pricing;
        }

        foreach ($data['price_types'] as $price) {
            $type = $price['type'];
            $data = $price['data'];

            if (ClassUtility::implementsInterface($type, PriceTypeInterface::class)) {
                $priceType = null;
                try {
                    /** @var PriceTypeInterface $priceType */
                    $priceType = $type::unserialize($currency, $data);
                } catch (\Exception $e) {
                    throw new InvalidPriceTypeException('Could not unserialize ' . $type . ' with data ' . json_encode($price), 0, $e);
                }

                if ($priceType instanceof PriceTypeInterface) {
                    $pricing->addPriceType($priceType);
                }
            } else {
                throw new InvalidPriceTypeException('Price Type ' . $type . ' does not exist or does not implement the PriceTypeInterface.');
            }
        }

        return $pricing;
    }

    /**
     * Serialize the Pricing instance to an array of primitives that can be encoded.
     *
     * @return array
     */
    public function serialize()
    {
        $data = [
            'regular_price' => $this->regularPrice->getInteger(),
            'price_types' => [],
        ];

        foreach ($this->priceTypes as $type) {
            $data['price_types'][] = [
                'type' => get_class($type),
                'data' => $type->serialize(),
            ];
        }

        return $data;
    }

    public function __debugInfo()
    {
        return [
            'currency' => $this->currency->toArray(),
            'regularPrice' => $this->regularPrice,
            'priceTypes' => $this->priceTypes,
        ];
    }
}
