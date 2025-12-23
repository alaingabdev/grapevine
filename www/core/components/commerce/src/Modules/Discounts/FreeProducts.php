<?php

namespace modmore\Commerce\Modules\Discounts;

use modmore\Commerce\Events\Admin\GeneratorEvent;
use modmore\Commerce\Events\Admin\TopNavMenu as TopNavMenuEvent;
use modmore\Commerce\Events\MessagePlaceholders;
use modmore\Commerce\Events\Order;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class FreeProducts extends BaseModule
{
    /** @var Response|null */
    protected $response;

    public function getName()
    {
        return 'commerce.module.free_products';
    }

    public function getAuthor()
    {
        return 'modmore';
    }

    public function getDescription()
    {
        return 'commerce.module.free_products.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        if (
            $this->adapter->hasPermission('commerce_discounts')
            && $this->adapter->hasPermission('commerce_discounts_free_products')
        ) {
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_INIT_GENERATOR, [$this, 'initGenerator']);
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_MENU, [$this, 'loadMenuItem']);
        }

        $dispatcher->addListener(\Commerce::EVENT_ORDER_AFTER_CALCULATE, [$this, 'checkOrder']);
        $dispatcher->addListener(\Commerce::EVENT_ORDER_MESSAGE_PLACEHOLDERS, [$this, 'messagePlaceholders']);
    }

    public function initGenerator(GeneratorEvent $event)
    {
        $generator = $event->getGenerator();
        $generator->addPage('discounts/free_products', '\modmore\Commerce\Admin\Modules\Discounts\FreeProducts\Active');
        $generator->addPage('discounts/free_products/create', '\modmore\Commerce\Admin\Modules\Discounts\FreeProducts\Create');
        $generator->addPage('discounts/free_products/update', '\modmore\Commerce\Admin\Modules\Discounts\FreeProducts\Update');
        $generator->addPage('discounts/free_products/delete', '\modmore\Commerce\Admin\Modules\Discounts\FreeProducts\Delete');
    }

    /**
     * @param Order $event
     */
    public function checkOrder(Order $event)
    {
        $order = $event->getOrder();
        // IMPORTANT: previously this checked $order->isPaid (which checks total_due == 0), HOWEVER, that failed to account
        // for removing the last (paid) item in an order. In such a case, the free products still need to be checked
        // to make sure a no longer eligible free product is removed from the cart as well. Issue #726
        //
        // Ideally this would be reworked where the availability check doesn't have to iterate on all of the free products
        // all the time as that may hurt performance, but rather Commerce can call a callback like $discount->isStillValid().
        if ($order->getState() !== \comOrder::STATE_CART || ($order->get('total') > 0 && $order->get('total_due') === 0)) {
            return;
        }

        $c = $this->adapter->newQuery('comFreeProductDiscount');
        $c->where([
            'class_key' => 'comFreeProductDiscount',
        ]);

        /** @var \comFreeProductDiscount $discount */
        foreach ($this->adapter->getIterator('comFreeProductDiscount', $c) as $discount) {
            $this->checkOrderDiscount($order, $discount);
        }
    }

    public function checkOrderDiscount(\comOrder $order, \comFreeProductDiscount $discount)
    {
        $available = $discount->isAvailable($order);
        $alreadyApplied = $discount->isInOrder($order);
        if (!$available && $alreadyApplied) {
            $discount->removeFromOrder($order);
        } elseif ($available && !$alreadyApplied) {
            $discount->addToOrder($order);
        }
    }

    public function loadMenuItem(TopNavMenuEvent $event)
    {
        $items = $event->getItems();

        $items['discounts']['submenu'][] = [
            'name' => $this->adapter->lexicon('commerce.free_products'),
            'key' => 'discounts/free_products',
            'link' => $this->adapter->makeAdminUrl('discounts/free_products'),
            'icon' => 'icon-tags',
        ];

        $event->setItems($items);
    }

    /**
     * @todo Implement a way to add more information about the free products applied to emails
     * @param MessagePlaceholders $event
     */
    public function messagePlaceholders(MessagePlaceholders $event)
    {
        $order = $event->getOrder();
        if ($coupon = $order->hasCoupon()) {
            $event->setPlaceholder('coupon', $coupon->toArray());
        }
    }
}
