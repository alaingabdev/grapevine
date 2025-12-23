<?php

namespace modmore\Commerce\Pricing\PriceType;

use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\PriceType\Interfaces\ItemPriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use MODX\Revolution\modUser;

final class User implements PriceTypeInterface, ItemPriceTypeInterface
{
    /**
     * @var \comCurrency
     */
    private $currency;

    /**
     * @var array [string username, int amount]
     */
    private $prices = [];

    public function __construct(\comCurrency $currency)
    {
        $this->currency = $currency;
    }

    /**
     * @param string $username
     * @param int $amount Price in cents
     * @return self
     */
    public function add($username, $amount)
    {
        $this->prices[(string)$username] = ['user' => (string)$username, 'amount' => (int)$amount];

        return $this;
    }

    /**
     * @param \comOrderItem $item
     * @return PriceInterface|false
     */
    public function getPriceForItem(\comOrderItem $item)
    {
        if (!$order = $item->getOrder()) {
            return false;
        }

        $userId = (int)$order->get('user');
        $user = $item->adapter->getObject('modUser', ['id' => $userId]);
        if (!($user instanceof \modUser || $user instanceof modUser)) {
            return false;
        }
        $username = $user->get('username');
        if (!array_key_exists($username, $this->prices)) {
            return false;
        }

        $amount = $this->prices[$username]['amount'];
        return new Price($this->currency, $amount);
    }

    public function getPrices()
    {
        return $this->prices;
    }

    public function getCurrency()
    {
        return $this->currency;
    }

    public function serialize()
    {
        return json_encode(array_values($this->prices));
    }

    public static function unserialize(\comCurrency $currency, $data)
    {
        $instance = new static($currency);

        $prices = json_decode($data, true);
        if (!is_array($prices)) {
            return $instance;
        }

        foreach ($prices as $price) {
            $instance->add($price['user'], $price['amount']);
        }

        return $instance;
    }

    public static function getTitle()
    {
        return 'commerce.price_type.user';
    }

    public static function getFields(\Commerce $commerce)
    {
        return [
            [
                'name' => 'amount',
                'type' => 'currency'
            ],
            [
                'name' => 'user',
                'type' => 'text',
            ],
        ];
    }

    public static function doFieldsRepeat()
    {
        return true;
    }

    public static function allowMultiple()
    {
        return false;
    }

    public function __debugInfo()
    {
        return [
            'currency' => $this->currency->toArray(),
            'prices' => $this->prices,
        ];
    }
}
