<?php

use modmore\Commerce\Traits\SoftDelete;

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
class comDiscount extends comSimpleObject
{
    use SoftDelete;

    public $lexiconKey;

    public function isAvailableForOrder(comOrder $order, comOrderItem $item)
    {
        // Check if we're active
        if ($this->get('removed')) {
            return 'discount_not_found';
        }
        if (!$this->get('active')) {
            return 'disabled';
        }

        // Check if the coupon code is still available
        $now = time();
        $availableFrom = $this->get('available_from');
        $availableUntil = $this->get('available_until');
        if ($availableFrom > 0 && $availableFrom > $now) {
            return 'not_yet_active';
        }
        if ($availableUntil > 0 && $availableUntil < $now) {
            return 'expired';
        }

        // Check if we haven't exceeded the maximum amount of uses
//        $uses = $this->adapter->getCount('comDiscountUsage', ['coupon' => $this->get('id')]);
//        $maxUses = $this->get('max_uses');
//        if ($maxUses > 0 && $uses >= $maxUses) {
//            return 'already_used';
//        }

        // Check if it's for specific products
        $products = $this->normalizeProducts();
        if (count($products) > 0 && !in_array($item->get('product'), $products, false)) {
            return 'product_specific';
        }

        // Check if we are in the right amount of items bracket
        $totalItems = $order->get('total_quantity');
        $minimumItems = $this->get('minimum_order_items');
        $maximumItems = $this->get('maximum_order_items');
        if ($minimumItems > 0 && $totalItems < $minimumItems) {
            return 'not_enough_items';
        }
        if ($maximumItems > 0 && $totalItems > $maximumItems) {
            return 'too_many_items';
        }

        // Check how much discount we already have to avoid a race condition between valid/invalid usage
        $alreadyAppliedDiscount = $order->get('discount');

        // Check if this order is between the minimum and the maximum order total that is allowed
        $orderTotal = $order->get('total') + $alreadyAppliedDiscount;
        $minimumTotal = $this->get('minimum_order_total');
        $maximumTotal = $this->get('maximum_order_total');
        if ($minimumTotal > 0 && $orderTotal < $minimumTotal) {
            return 'total_too_low';
        }
        if ($maximumTotal > 0 && $orderTotal > $maximumTotal) {
            return 'total_too_high';
        }
        return true;
    }

    public function applyPercentageToItem(comOrderItem $item)
    {
        $key = $this->lexiconKey . '_' . $this->get('id');
        /** @var \comOrderItemAdjustment $adjustment */
        $adjustment = $this->adapter->getObject('comOrderItemDiscountAdjustment', [
            'key' => $key,
            'item' => $item->get('id'),
        ]);
        if (!$adjustment) {
            $adjustment = $this->adapter->newObject('comOrderItemDiscountAdjustment');
            $adjustment->fromArray([
                'key' => $key,
                'name' => $this->adapter->lexicon('commerce.applied_' . $this->lexiconKey, $this->toArray()),
                'show_on_order' => true,
            ]);
        }
        $adjustment->set('price_change_percentage', $this->get('discount_percentage'));

        $item->addPriceAdjustment($adjustment, false);
    }

    public function removeFromItem(comOrderItem $item)
    {
        $key = $this->lexiconKey . '_' . $this->get('id');
        /** @var \comOrderItemAdjustment $adjustment */
        $adjustment = $this->adapter->getObject('comOrderItemDiscountAdjustment', [
            'key' => $key,
            'item' => $item->get('id'),
        ]);
        if ($adjustment instanceof comOrderItemAdjustment) {
            $adjustment->remove();
        }
    }

    /**
     * Returns an array of the product IDs this discount is allowed to be applied to. When no product restriction is
     * set, the array is empty.
     *
     * @return array
     */
    protected function normalizeProducts()
    {
        $products = $this->get('products');
        if (empty($products)) {
            return [];
        }
        $products = explode(',', $products);
        $products = array_map('intval', $products);
        return $products;
    }
}
