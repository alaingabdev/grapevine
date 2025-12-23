<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Events\OrderState;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class UpdateStock extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.updatestock';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.updatestock.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_STATE_CART_TO_PROCESSING, array($this, 'reduceStock'));
    }

    public function reduceStock(OrderState $event)
    {
        $order = $event->getOrder();
        if (!$order->isPaid()) {
            return;
        }

        $items = $order->getItems();
        foreach ($items as $item) {
            if ($product = $item->getProduct()) {
                $product->updateStock($item->get('quantity'));
            }
        }
    }
}
