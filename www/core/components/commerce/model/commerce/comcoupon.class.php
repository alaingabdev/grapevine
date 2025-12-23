<?php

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
class comCoupon extends comSimpleObject
{
    use \modmore\Commerce\Traits\SoftDelete;

    /**
     * Checks if the coupon is available for the specified order. This returns either true, or a string with
     * an error message (process it through the lexicon).
     *
     * @param comOrder $order
     * @return true|string
     */
    public function isAvailableForOrder(comOrder $order)
    {
        if ($this->get('removed')) {
            return 'coupon_not_found';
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
        $uses = $this->adapter->getCount('comCouponUsage', ['coupon' => $this->get('id')]);
        $maxUses = $this->get('max_uses');
        if ($maxUses > 0 && $uses >= $maxUses) {
            return 'already_used';
        }

        // Check if it's for specific products
        $products = $this->getProductRestriction();
        if (count($products) > 0) {
            $allowed = false;
            $items = $order->getItems();
            foreach ($items as $item) {
                if (in_array($item->get('product'), $products, false)) {
                    $allowed = true;
                }
            }

            if (!$allowed) {
                return 'product_specific';
            }
        }

        // check for existing coupon items; taking into account we may have fixed coupon items as well which should not count
        $items = $order->getItems();
        $couponItems = count(array_filter($items, static function (comOrderItem $item) {
            return $item->getProperty('is_fixed_coupon');
        }));
        $quantity = array_reduce($items, static function ($carry, comOrderItem $item) {
            return $carry + $item->get('quantity');
        });
        $totalItems = $quantity - $couponItems;
        $minimumItems = $this->get('minimum_order_items');
        $maximumItems = $this->get('maximum_order_items');
        if ($minimumItems > 0 && $totalItems < $minimumItems) {
            return 'not_enough_items';
        }
        if ($maximumItems > 0 && $totalItems > $maximumItems) {
            return 'too_many_items';
        }

        // Check how much discount we already have to avoid a race condition between valid/invalid coupon usage
        $alreadyAppliedDiscount = 0;
        if ($coupon = $order->hasCoupon()) {
            $alreadyAppliedDiscount = $coupon->calculateTotalDiscount($order);
        }

        // Check if this order is between the minimum and the maximum order total that is allowed for this method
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

    public function applyToOrder(comOrder $order)
    {
        if (true !== $this->isAvailableForOrder($order)) {
            return false;
        }

        $link = new \modmore\Commerce\Order\Field\Coupon($this->commerce, 'coupon', [
            'id' => $this->get('id'),
            'code' => $this->get('code'),
        ]);
        $order->setOrderField($link);

        $fixed = $this->get('discount');
        $key = 'COUPON-' . $this->get('code');

        if ($fixed > 0) {
            $items = $order->getItems();
            $discountItem = null;
            foreach ($items as $item) {
                if ($item->get('sku') === $key) {
                    $discountItem = $item;
                }
            }
            /** @var comOrderItem $discountItem */
            if ($discountItem instanceof comOrderItem) {
                $discountItem->set('quantity', 1);
                $discountItem->set('price', -$fixed);
                $discountItem->save();
            } else {
                $discountItem = $this->adapter->newObject('comOrderItem');
                $discountItem->fromArray([
                    'sku' => $key,
                    'name' => $this->adapter->lexicon('commerce.coupon_name', $this->toArray()),
                    'quantity' => 1,
                    'price' => -$fixed,
                    'allow_update' => false,
                ]);
                $discountItem->setProperty('is_fixed_coupon', true);
                $order->addItem($discountItem);
            }
        }

        // Refresh the items cache and update order totals
        $order->getItems(false);
        $order->calculate(true);
        return true;
    }

    public function applyToItem(comOrderItem $item)
    {
        // If the coupon is only valid for specific products, check if allowed
        $products = $this->getProductRestriction();
        if (count($products) > 0 && !in_array($item->get('product'), $products, false)) {
            return;
        }

        $percentageDiscountKey = 'COUPON-' . $this->get('code');
        /** @var comOrderItemDiscountAdjustment $adjustment */
        $adjustment = $this->adapter->getObject('comOrderItemDiscountAdjustment', [
            'key' => $percentageDiscountKey,
            'item' => $item->get('id'),
        ]);
        if (!$adjustment) {
            $adjustment = $this->adapter->newObject('comOrderItemDiscountAdjustment');
            $adjustment->fromArray([
                'key' => $percentageDiscountKey,
                'item' => $item->get('id'),
                'name' => $this->adapter->lexicon('commerce.coupon_name', $this->toArray()),
                'show_on_order' => true,
            ]);
        }

        $adjustment->set('price_change_percentage', $this->get('discount_percentage'));
        $item->addPriceAdjustment($adjustment, false);
    }

    public function calculateItemDiscount(comOrderItem $item)
    {
        $subtotal = $item->getSubtotal();
        $percentage = $this->get('discount_percentage');
        if ($percentage > 0) {
            return ceil($subtotal / 100 * $percentage);
        }
        return 0;
    }

    /**
     * Removes the coupon discount from the order
     *
     * @param comOrder $order
     * @return bool
     */
    public function removeFromOrder(comOrder $order)
    {
        $coupon = $order->hasCoupon();
        if ($coupon->get('id') !== $this->get('id')) {
            return false;
        }

        // Unset the property and order fields
        $order->unsetProperty('coupon');
        $order->removeOrderField('coupon');
        $order->save();

        // Get rid of the applied discounts
        $items = $order->getItems();
        $key = 'COUPON-' . $this->get('code');

        foreach ($items as $item) {
            if ($item->get('sku') === $key) {
                $order->removeItem($item);
            }

            $item->removePriceAdjustment($key);
        }

        $order->getItems(false);
        return true;
    }

    /**
     * Returns an array of the product IDs this coupon is allowed to be applied to. When no product restriction is
     * set, the array is empty.
     *
     * @return array
     */
    public function getProductRestriction()
    {
        $products = $this->get('products');
        if (empty($products)) {
            return [];
        }
        $products = explode(',', $products);
        $products = array_map('intval', $products);
        return $products;
    }


    /**
     * @param $order
     * @return int
     */
    public function calculateTotalDiscount(\comOrder $order)
    {
        $discount = 0;
        $key = 'COUPON-' . $this->get('code');
        $items = $order->getItems();
        foreach ($items as $item) {
            if (strpos($item->get('sku'), 'COUPON-') === 0) {
                $discount += abs($item->get('total'));
            }

            /** @var \comOrderItemDiscountAdjustment[] $adjustments */
            $adjustments = $this->adapter->getCollection('comOrderItemDiscountAdjustment', ['item' => $item->get('id')]);
            foreach ($adjustments as $adjustment) {
                if ($adjustment->get('key') === $key) {
                    $discount += $adjustment->get('total_change');
                }
            }
        }

        return $discount;
    }
}
