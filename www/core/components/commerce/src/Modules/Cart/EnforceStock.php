<?php

namespace modmore\Commerce\Modules\Cart;

use comTransaction;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Events\Order;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class EnforceStock extends BaseModule
{
    /**
     * @var \modmore\Commerce\Frontend\Response|null
     */
    private $_checkoutResponse;

    public function getName()
    {
        return 'commerce.module.enforcestock';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.enforcestock.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_ORDER_BEFORE_CALCULATE, [$this, 'checkStock']);
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, [$this, 'beforeCheckoutStep']);
    }

    public function beforeCheckoutStep(Checkout $event)
    {
        $this->_checkoutResponse = $event->getResponse();
    }

    /**
     * @param Order $event
     */
    public function checkStock(Order $event)
    {
        $order = $event->getOrder();

        // Avoid race conditions by checking transactions to make sure this doesn't run after payment.
        $checkStock = !$order->isPaid() && $order->getState() === \comOrder::STATE_CART;
        $transactions = $order->getTransactions();
        foreach ($transactions as $transaction) {
            $status = $transaction->get('status');
            if ($status >= comTransaction::STATUS_NEW) {
                $checkStock = false;
            }
        }
        if (!$checkStock) {
            return;
        }

        // Keep tabs on items in the cart in case the CombineProducts module isn't used
        $totalInCart = [];

        // Get all items
        $items = $order->getItems();
        foreach ($items as $item) {
            // Don't count free products that were added by the FreeProducts module. This avoids a race condition
            // of the free product being added/removed if its no longer in stock.
            // @todo As a future enhancement, allow limiting stock for free products https://github.com/modmore/Commerce/issues/712
            if ($item->getProperty('free_product')) {
                continue;
            }
            if ($product = $item->getProduct()) {
                if ($product->hasInfiniteStock()) {
                    continue;
                }

                // Update the number of items we have in the cart in total
                $productId = $product->get('id');
                if (!array_key_exists($productId, $totalInCart)) {
                    $totalInCart[$productId] = 0;
                }

                $totalInCart[$productId] += $item->get('quantity');

                $stock = $product->getStock();

                // Check against the available stock
                if ($totalInCart[$productId] > $stock) {
                    if ($stock <= 0) {
                        $order->removeItem($item);
                        $message = $this->adapter->lexicon('commerce.module.enforcestock.out_of_stock', [
                            'product' => $product->get('name'),
                        ]);
                    } else {
                        // See if we can keep the order item with a lower quantity, or if we need to remove it
                        $diff = $totalInCart[$productId] - $stock;
                        $newQuantity = $item->get('quantity') - $diff;
                        if ($newQuantity >= 1) {
                            $order->updateItemQuantity($item, $newQuantity);
                            // We don't have access to the response here, so set an order property signifying the added
                            // to cart message should still be displayed.
                            $order->setProperty('new_quantity', 1);
                        } else {
                            $order->removeItem($item);
                        }

                        // Set a message to the user
                        $message = $this->adapter->lexicon('commerce.module.enforcestock.too_much', [
                            'product' => $product->get('name'),
                            'in_stock' => $stock,
                        ]);
                    }

                    if ($this->_checkoutResponse) {
                        $this->_checkoutResponse->addError($message, Response::ERR_INSUFFICIENT_STOCK);
                        $this->_checkoutResponse->setMessage($message, false);
                    } else {
                        $order->setProperty('stock_message', $message);
                    }

                    $order->save();
                }
            }
        }
    }
}
