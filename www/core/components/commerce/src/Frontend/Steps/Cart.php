<?php

namespace modmore\Commerce\Frontend\Steps;

use comOrderItem;
use comProduct;
use modmore\Commerce\Events\Cart\Item;
use modmore\Commerce\Exceptions\InvalidProductException;
use modmore\Commerce\Frontend\Requirements\NewOrder;

class Cart extends Step
{
    public function process(array $data = array())
    {
        $refresh = false;
        if (array_key_exists('add_to_cart', $data)) {
            if (array_key_exists('products', $data) && is_array($data['products'])) {
                $this->addToCart($data['products']);
            } elseif (array_key_exists('product', $data) && is_numeric(trim($data['product']))) {
                $this->addProductToCart($data['product'], $data);
            }
            $refresh = true;
        }

        // Handle removing an item from the cart
        if (array_key_exists('remove_item', $data) && is_numeric($data['remove_item'])) {
            $items = $this->order->getItems();
            foreach ($items as $item) {
                if ($item->get('id') == $data['remove_item']) {
                    $this->order->removeItem($item);
                    $this->response->setMessage($this->adapter->lexicon('commerce.item_removed'));
                    $refresh = true;
                }
            }
        }

        // Update order quantities (single post for the entire cart)
        elseif (
            array_key_exists('update_cart', $data)
            && array_key_exists('items', $data)
            && is_array($data['items'])
        ) {
            $orderItems = $this->order->getItems();
            foreach ($data['items'] as $itemId => $quantity) {
                $quantity = (int)$quantity;
                // Find the order item that needs to be updated
                foreach ($orderItems as $item) {
                    if ($item->get('id') === $itemId && $item->get('allow_update')) {
                        $this->order->updateItemQuantity($item, $quantity);
                    }
                }
            }
            $refresh = true;
            $this->response->setMessage($this->adapter->lexicon('commerce.cart_updated'));
        }

        // Remove all items from the cart
        elseif (array_key_exists('empty_cart', $data)) {
            $orderItems = $this->order->getItems();
            foreach ($orderItems as $orderItem) {
                $this->order->removeItem($orderItem);
            }
            $refresh = true;
            $this->response->setMessage($this->adapter->lexicon('commerce.cart.empty_your_cart_msg'));
        }

        // Handle moving to the next step
        elseif (array_key_exists('checkout', $data) && !empty($data['checkout'])) {
            $this->prepareCheckout();
        }

        if ($refresh) {
            $this->order->getItems(false);
            // For new orders we need to calculate early here, so shipping method availability checks work
            if (
                $this->order->get('class_key') === \comSessionCartOrder::class
                && $this->order->get('total_quantity') === 0
            ) {
                $this->order->calculate(false);
            }

            $this->order->getShipments(true);
            $this->order->calculate(true);
            $this->order->persistOrderIdToSession();
        }

        // Output the result
        $this->checkout->output($this, 'frontend/checkout/cart.twig');
    }

    protected function loadRequirements()
    {
        return [
            new NewOrder(false)
        ];
    }


    public function addToCart(array $products)
    {
        foreach ($products as $id => $options) {
            $this->addProductToCart($id, $options);
        }
    }

    /**
     * @param $id
     * @param $options
     * @return bool
     */
    public function addProductToCart($id, $options)
    {
        $id = (int)trim($id);
        if (!is_array($options)) {
            $options = [];
        }

        try {
            $item = $this->createOrderItem($id, $options);
            if ($item instanceof \comOrderItem) {
                $this->order->addItem($item, false, false);
                $this->response->setMessage($this->adapter->lexicon('commerce.added_item_to_cart', ['name' => $item->getName()]));

                return true;
            }
        } catch (InvalidProductException $e) {
            $this->response->addError($this->adapter->lexicon('commerce.could_not_find_product'));
        }
        return false;
    }

    /**
     * @param int $productId
     * @param array $options
     * @return \comOrderItem|false
     * @throws InvalidProductException
     */
    public function createOrderItem($productId = 0, array $options = array())
    {
        $quantity = (isset($options['quantity']) && is_numeric($options['quantity'])) ? (int)$options['quantity'] : 1;
        if ($quantity < 1) {
            return false;
        }

        $itemClass = $this->adapter->getOption('commerce.classes.order_item', null, comOrderItem::class, true);
        /** @var \comOrderItem $item */
        $item = $this->adapter->newObject($itemClass);
        $item->setOrder($this->order);

        /** @var \comProduct $product */
        $product = $this->adapter->getObject(comProduct::class, ['id' => $productId, 'removed' => false]);
        if (!($product instanceof \comProduct)) {
            throw new InvalidProductException($this->adapter->lexicon('commerce.product_doesnt_exist'));
        }

        $item->set('quantity', $quantity);
        $item->set('currency', $this->order->get('currency'));
        $item->fromProduct($product);

        $this->commerce->dispatcher->dispatch(\Commerce::EVENT_ITEM_ADDED_TO_CART, new Item($item, $options));

        $this->order->log('commerce.log.item_added', false, ['id' => $item->get('id'), 'name' => $item->get('name'), 'quantity' => $item->get('quantity')]);

        return $item;
    }

    public function prepareCheckout()
    {
        // Make sure we have items in the cart
        $items = $this->order->getItems();
        if (empty($items)) {
            $this->response->addError($this->adapter->lexicon('commerce.cart_empty'), 1001);
            return false;
        }

        // If we're dealing with a Session Order, recreate it as standard order so it's in the DB ready for checkout
        if ($this->order instanceof \comSessionCartOrder) {
            $this->order = $this->checkout->order = $this->order->createPersistedCartOrder();
        }

        $this->response->setRedirect($this->checkout->getStepLink());
        return true;
    }
}
