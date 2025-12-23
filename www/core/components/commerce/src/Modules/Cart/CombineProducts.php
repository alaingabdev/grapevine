<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Events\Order;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class CombineProducts extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.combineproducts';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.combineproducts.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_ORDER_BEFORE_CALCULATE, array($this, 'combineItems'));
    }

    public function combineItems(Order $event)
    {
        $order = $event->getOrder();

        // Only fire on cart orders; we don't want this module updating any completed or processing carts
        if ($order->getState() === \comOrder::STATE_CART) {
            // Get all items in this order
            $items = $order->getItems();

            /** @var \comOrderItem[] $uniqueItems */
            $uniqueItems = array();

            // Loop over the items
            foreach ($items as $item) {
                //@todo refactor to separate method
                // Create a unique identifier based on the SKU and price; product ID and SKU alone is not enough as
                // there could theoretically be items with the same SKU but different prices.
                $identifier = $item->get('product') . '---' . $item->get('sku') . '---' . $item->get('price');

                // If we've had this item before, we can combine them by updating the quantity on the first item
                // and removing the second item entirely.
                if (isset($uniqueItems[$identifier])) {
                    $primaryItem = $uniqueItems[$identifier];
                    $primaryItem->set('quantity', $primaryItem->get('quantity') + $item->get('quantity'));
                    $order->removeItem($item);
                }
                // If we haven't seen this item before, we store it in the temporary array by its identifier
                else {
                    $uniqueItems[$identifier] = $item;
                }
            }

            // Go over each of the unique items, and update the ones that have been changed
            foreach ($uniqueItems as $item) {
                if ($item->isDirty('quantity')) {
                    $item->save();
                }
            }

            // Refresh the items cache to make sure we're seeing the updated information in the cart
            $order->getItems(false);
        }
    }
}
