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
class comFreeProductDiscount extends comDiscount
{
    public $lexiconKey = 'free_products';

    /**
     * Check if this free product is in an order
     *
     * @param comOrder $order
     * @return bool
     */
    public function isInOrder(comOrder $order)
    {
        $items = $order->getItems();
        $products = $this->normalizeProducts();

        foreach ($items as $item) {
            if (\in_array($item->get('product'), $products, true) && $item->getProperty('free_product')) {
                // Force the quantity to 1; race conditions can sometimes make the quantity increase
                if ($item->get('quantity') > 1) {
                    $item->set('quantity', 1);
                    $item->save();
                }
                return true;
            }
        }

        return false;
    }

    public function isAvailable(comOrder $order)
    {
        if ($this->get('removed')) {
            return false;
        }

        if (!$this->get('active')) {
            return false;
        }

        // Check if order has items
        $items = $order->getItems();
        if (\count($items) === 0) {
            return false;
        }

        $currentTime = time();
        $availableFrom = $this->get('available_from');
        $availableUntil = $this->get('available_until');
        if ($availableFrom > 0 && $availableFrom > $currentTime) {
            return false;
        }
        if ($availableUntil > 0 && $availableUntil < $currentTime) {
            return false;
        }

        // Check if this order is between the minimum and the maximum order total that is allowed
        $orderTotal = $order->get('total');
        $minimumTotal = $this->get('minimum_order_total');
        $maximumTotal = $this->get('maximum_order_total');
        if ($minimumTotal > 0 && $orderTotal < $minimumTotal) {
            return false;
        }
        if ($maximumTotal > 0 && $orderTotal > $maximumTotal) {
            return false;
        }

        $excluded = array_filter(array_map('intval', (array)$this->getProperty('order_excluded_products')));
        $required = array_filter(array_map('intval', (array)$this->getProperty('order_required_products')));
        $one_of = array_filter(array_map('intval', (array)$this->getProperty('order_one_of_products')));
        $hasOneOf = count($one_of) === 0;
        $totalItems = $order->get('total_quantity');

        $items = $order->getItems();
        foreach ($items as $item) {
            $id = $item->get('product');
            if (in_array($id, $excluded, true)) {
                return false;
            }

            if (in_array($id, $required, true)) {
                unset($required[array_search($id, $required, true)]);
            }

            if (in_array($id, $one_of, true)) {
                $hasOneOf = true;
            }

            // Make sure the free product is not counted in the quantity temporarily.
            if ($item->getProperty('free_product') === $this->get('id')) {
                $totalItems--;
            }
        }

        // Check to see if free product should be included based on current quantity.
        $minimumItems = $this->get('minimum_order_items');
        $maximumItems = $this->get('maximum_order_items');
        if ($minimumItems > 0 && $totalItems < $minimumItems) {
            return false;
        }
        if ($maximumItems > 0 && $totalItems > $maximumItems) {
            return false;
        }

        // Make sure all required items were in the order
        if (count($required) !== 0) {
            return false;
        }

        // At least one of the other required products
        if (!$hasOneOf) {
            return false;
        }

        return true;
    }

    /**
     * Generate order items for the free products
     *
     * @param comOrder $order
     */
    public function addToOrder(comOrder $order)
    {
        $products = $this->getProducts();

        foreach ($products as $product) {
            /**
             * Create the order item to add to the cart.
             *
             * @var comOrderItem $item
             */
            $item = $this->adapter->newObject('comOrderItem');
            // Store a reference of the discount with the order item
            $item->setProperty('free_product', $this->get('id'));

            // Store a reference to the order
            $item->setOrder($order);

            // Create item from the product
            $item->fromProduct($product);

            // Make sure the price is free, and that the user can't edit it themselves
            $item->set('price', 0);
            $item->set('allow_update', false);
            $item->set('is_manual_price', true);


            // Add to the order
            $order->addItem($item);
        }
    }

    public function removeFromOrder(comOrder $order)
    {
        $items = $order->getItems();
        foreach ($items as $item) {
            if ($item->getProperty('free_product') === $this->get('id')) {
                $order->removeItem($item);
            }
        }
    }

    /**
     * Get the products field as an array of comProducts
     *
     * @return comProduct[]
     */
    protected function getProducts()
    {
        $productIds = $this->normalizeProducts();

        if (count($productIds) === 0) {
            return [];
        }

        $c = $this->adapter->newQuery('comProduct');
        $c->where([
            'removed' => false,
            'id:IN' => $productIds,
        ]);

        return (array)$this->adapter->getCollection('comProduct', $c);
    }
}
