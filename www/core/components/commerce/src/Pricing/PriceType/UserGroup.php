<?php

namespace modmore\Commerce\Pricing\PriceType;

use comCurrency;
use comOrderItem;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\PriceType\Interfaces\ItemPriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use MODX\Revolution\modUser;

final class UserGroup implements PriceTypeInterface, ItemPriceTypeInterface
{
    /**
     * @var comCurrency
     */
    private $currency;

    /**
     * @var array [int usergroup, int amount]
     */
    private $prices = [];

    public function __construct(comCurrency $currency)
    {
        $this->currency = $currency;
    }

    /**
     * @param int $userGroupID
     * @param int $amount Price in cents
     * @return self
     */
    public function add(int $userGroupID, int $amount): self
    {
        $this->prices[] = ['usergroup' => $userGroupID, 'amount' => $amount];

        return $this;
    }

    /**
     * @param comOrderItem $item
     * @return PriceInterface|false
     */
    public function getPriceForItem(comOrderItem $item)
    {
        if (!$order = $item->getOrder()) {
            return false;
        }

        $userId = (int)$order->get('user');
        $user = $item->adapter->getObject('modUser', ['id' => $userId]);
        if (!($user instanceof \modUser || $user instanceof modUser)) {
            return false;
        }

        $groups = $user->getUserGroups();

        foreach ($this->prices as $price) {
            if (in_array($price['usergroup'], $groups, true)) {
                $a = new Price($this->currency, $price['amount']);
                return $a;
            }
        }
        return false;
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

    public static function unserialize(comCurrency $currency, $data)
    {
        $instance = new static($currency);

        $prices = json_decode($data, true);
        if (!is_array($prices)) {
            return $instance;
        }

        foreach ($prices as $price) {
            $instance->add($price['usergroup'], $price['amount']);
        }

        return $instance;
    }

    public static function getTitle()
    {
        return 'commerce.price_type.usergroup';
    }

    public static function getFields(\Commerce $commerce)
    {
        $options = [];
        foreach ($commerce->adapter->getIterator('modUserGroup') as $ug) {
            $options[$ug->get('id')] = $ug->get('name');
        }
        return [
            [
                'name' => 'amount',
                'type' => 'currency'
            ],
            [
                'name' => 'usergroup',
                'type' => 'select',
                'options' => $options,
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
