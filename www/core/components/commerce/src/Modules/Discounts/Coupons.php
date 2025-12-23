<?php

namespace modmore\Commerce\Modules\Discounts;

use comCoupon;
use Commerce;
use comOrderItem;
use modmore\Commerce\Admin\Configuration\Checklist;
use modmore\Commerce\Events\Admin\GeneratorEvent;
use modmore\Commerce\Events\Admin\TopNavMenu as TopNavMenuEvent;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Events\MessagePlaceholders;
use modmore\Commerce\Events\OrderItem;
use modmore\Commerce\Events\OrderState;
use modmore\Commerce\Events\Reports;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Frontend\Steps\Cart;
use modmore\Commerce\Modules\BaseModule;
use MODX\Revolution\modUser;
use modmore\Commerce\Dispatcher\EventDispatcher;

class Coupons extends BaseModule
{
    /** @var Response|null */
    protected $response;

    public function getName()
    {
        return 'commerce.module.coupons';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.coupons.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        if (
            $this->adapter->hasPermission('commerce_discounts')
            && $this->adapter->hasPermission('commerce_discounts_coupons')
        ) {
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_INIT_GENERATOR, array($this, 'initGenerator'));
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_MENU, array($this, 'loadMenuItem'));
        }

        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'processCheckoutStep'));
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_AFTER_STEP, array($this, 'processAfterCheckoutStep'));
        $dispatcher->addListener(\Commerce::EVENT_STATE_CART_TO_PROCESSING, array($this, 'processStateChange'));
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_REPORTS_GET_REPORTS, array($this, 'registerReports'));
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_CHECKLIST_GET_CHECKS, array($this, 'registerChecks'));
        $dispatcher->addListener(\Commerce::EVENT_ORDERITEM_BEFORE_CALCULATE, [$this, 'calculateItemDiscount']);
        $dispatcher->addListener(\Commerce::EVENT_ORDER_MESSAGE_PLACEHOLDERS, [$this, 'messagePlaceholders']);
        $dispatcher->addListener(\Commerce::EVENT_ORDERITEM_BEFORE_ADD, [$this, 'updateDiscountTotal']);
        $dispatcher->addListener(\Commerce::EVENT_ORDERITEM_UPDATED, [$this, 'updateDiscountTotal']);
        $dispatcher->addListener(\Commerce::EVENT_ORDERITEM_REMOVED, [$this, 'updateDiscountTotalOnRemove']);
    }

    public function initGenerator(GeneratorEvent $event)
    {
        $generator = $event->getGenerator();
        $generator->addPage('discounts/coupons', '\modmore\Commerce\Admin\Modules\Coupons\Active');
        $generator->addPage('discounts/coupons/expired', '\modmore\Commerce\Admin\Modules\Coupons\Expired');
        $generator->addPage('discounts/coupons/usage', '\modmore\Commerce\Admin\Modules\Coupons\Usage');
        $generator->addPage('discounts/coupons/create', '\modmore\Commerce\Admin\Modules\Coupons\Create');
        $generator->addPage('discounts/coupons/update', '\modmore\Commerce\Admin\Modules\Coupons\Update');
        $generator->addPage('discounts/coupons/delete', '\modmore\Commerce\Admin\Modules\Coupons\Delete');
        $generator->addPage('discounts/coupons/usage', '\modmore\Commerce\Admin\Modules\Coupons\Usage\Overview');
    }

    public function calculateItemDiscount(OrderItem $event)
    {
        $item = $event->getItem();

        // Don't apply discounts on coupons
        if (strpos($item->get('sku'), 'COUPON-') === 0) {
            return;
        }

        // Check if we have an order
        $order = $event->getOrder();
        if (!$order) {
            return;
        }

        // and that we have a coupon
        $coupon = $order->hasCoupon();
        if (!$coupon) {
            return;
        }

        // and that the order is still in cart/pending state
        if ($order->isPaid() || $order->getState() !== \comOrder::STATE_CART) {
            return;
        }

        // If the coupon is no longer valid, remove it from the order
        $isValid = $coupon->isAvailableForOrder($order);
        if ($isValid !== true) {
            $coupon->removeFromOrder($order);

            // If we have a response (from an earlier event being triggered), set a message about the coupon
            if ($this->response) {
                $message = $this->adapter->lexicon('commerce.coupon_error.' . $isValid, $coupon->toArray());
                $this->response->addError($message, 'coupon_' . $isValid);
            }
            return;
        }

        // Apply a percentage discount to the item through item adjustments
        $coupon->applyToItem($item);
    }

    public function loadMenuItem(TopNavMenuEvent $event)
    {
        $items = $event->getItems();

        $items['discounts']['submenu'][] = [
            'name' => $this->adapter->lexicon('commerce.coupons'),
            'key' => 'discounts/coupons',
            'link' => $this->adapter->makeAdminUrl('discounts/coupons'),
            'icon' => 'icon-tags',
        ];

        $items['discounts']['submenu'][] = [
            'name' => $this->adapter->lexicon('commerce.expired_coupons'),
            'key' => 'discounts/coupons/expired',
            'link' => $this->adapter->makeAdminUrl('discounts/coupons/expired'),
            'icon' => 'icon-calendar-times-o',
            'classes' => 'sub-level-2',
        ];

        $items['discounts']['submenu'][] = [
            'name' => $this->adapter->lexicon('commerce.coupon_usage'),
            'key' => 'discounts/coupons/usage',
            'link' => $this->adapter->makeAdminUrl('discounts/coupons/usage'),
            'icon' => 'icon-bars',
            'classes' => 'sub-level-2',
        ];

        $event->setItems($items);
    }

    public function registerReports(Reports $event)
    {
        $event->addReport(new \modmore\Commerce\Reports\Coupons($this->commerce));
    }

    public function registerChecks(\modmore\Commerce\Events\Checklist $event)
    {
        $event->addCheck(new Checklist\Coupons($this->commerce));
    }

    public function processCheckoutStep(Checkout $event)
    {
        $step = $event->getStep();
        $response = $event->getResponse();
        $order = $event->getOrder();
        $step->setPlaceholder('coupons_enabled', true);

        // Keep track of the response - this allows other events that are fired later to add a message to it.
        $this->response = $response;

        // Only trigger in the Cart
        if ($step instanceof Cart) {
            // Check if a coupon code was added
            if ($code = $event->getDataKey('coupon')) {
                $this->validateCoupon($order, $response, $code);
            }

            // Check if the coupon code should be removed
            elseif ($event->getDataKey('remove_coupon', false)) {
                $coupon = $order->hasCoupon();
                if ($coupon && $coupon->removeFromOrder($order)) {
                    $message = $this->adapter->lexicon('commerce.coupon_removed', $coupon->toArray());
                    $response->setMessage($message);
                    $order->calculate(true);
                }
            }
        }
    }

    public function processAfterCheckoutStep(Checkout $event): void
    {
        $step = $event->getStep();
        $response = $event->getResponse();
        $order = $event->getOrder();

        // If we have a coupon...
        if ($coupon = $order->hasCoupon()) {
            if (!$order->isPaid() && $order->getState() === \comOrder::STATE_CART) {
                // Make sure it's still valid and remove if it isn't
                $isValid = $coupon->isAvailableForOrder($order);
                if ($isValid !== true) {
                    $coupon->removeFromOrder($order);
                    $message = $this->adapter->lexicon('commerce.coupon_error.' . $isValid, $coupon->toArray());
                    $response->addError($message, 'coupon_' . $isValid);
                    return;
                }
            }

            // Set placeholders for the template to use
            $step->setPlaceholder('coupon', $coupon->toArray());
        }
    }

    public function processStateChange(OrderState $event)
    {
        $order = $event->getOrder();
        if ($order->isPaid() && $coupon = $order->hasCoupon()) {
            $user = $this->adapter->getUser();
            $userId = ($user instanceof \modUser || $user instanceof modUser) ? $user->get('id') : 0;

            $discount = $coupon->calculateTotalDiscount($order);
            $couponUsage = $this->adapter->newObject('comCouponUsage');
            $couponUsage->fromArray([
                'coupon' => $coupon->get('id'),
                'order' => $order->get('id'),
                'user' => $userId,
                'discount' => $discount,
                'used_on' => time(),
            ]);
            $couponUsage->save();

            $coupon->set('last_used', time());
            $coupon->save();
        }
    }

    public function validateCoupon(\comOrder $order, Response $response, $code)
    {
        // Check if we already have another coupon
        $existing = $order->hasCoupon();
        if ($existing) {
            $message = $this->adapter->lexicon('commerce.coupon_error.already_applied');
            $response->addError($message, 'coupon_already_applied');
            return;
        }

        // If not, we're good, so we can go ahead and check if the coupon exists and is valid
        $coupon = $this->adapter->getObject('comCoupon', ['code' => $code, 'removed' => false]);
        if (!$coupon instanceof \comCoupon) {
            $message = $this->adapter->lexicon('commerce.coupon_error.notfound');
            $response->addError($message, 'coupon_not_found');
            return;
        }

        // This will check if the coupon is currently active, if the order is big enough etc.
        $isValid = $coupon->isAvailableForOrder($order);
        if ($isValid !== true) {
            $message = $this->adapter->lexicon('commerce.coupon_error.' . $isValid, $coupon->toArray());
            $response->addError($message, 'coupon_' . $isValid);
            return;
        }

        // Applies the discount to the order, how it is added may depend on the type of discount
        if ($coupon->applyToOrder($order)) {
            $message = $this->adapter->lexicon('commerce.coupon_added', $coupon->toArray());
            $response->setMessage($message);
            $order->log('commerce.coupon_added_log', false, $coupon->get(['id', 'code']));
        }
    }

    public function messagePlaceholders(MessagePlaceholders $event)
    {
        $order = $event->getOrder();
        if ($coupon = $order->hasCoupon()) {
            $event->setPlaceholder('coupon', $coupon->toArray());
        }
    }

    /**
     * Prevents order total from becoming negative
     * @param OrderItem $event
     * @param string $type
     * @return void
     */
    public function updateDiscountTotal(OrderItem $event, string $type)
    {
        $order = $event->getOrder();
        $eventItem = $event->getItem();
        $fixedCouponItem = null;
        $orderTotalBeforeTax = 0;

        $items = $order->getItems(false);
        foreach ($items as $item) {
            if ($item->getProperty('is_fixed_coupon')) {
                $fixedCouponItem = $item;
                continue;
            }
            // Since the order item remove event includes the removed item, don't include that.
            if ($type === Commerce::EVENT_ORDERITEM_REMOVED && ($item->get('id') === $eventItem->get('id'))) {
                continue;
            }

            $orderTotalBeforeTax += $item->get('total_before_tax');
        }

        if (!$fixedCouponItem instanceof comOrderItem) {
            return;
        }

        if (!$coupon = $order->hasCoupon()) {
            return;
        }

        if ($coupon->get('discount') >= $orderTotalBeforeTax) {
            $fixedCouponItem->set('price', -$orderTotalBeforeTax);
        } else {
            $fixedCouponItem->set('price', -$coupon->get('discount'));
        }
    }

    /**
     * Specifies the event key
     * @param OrderItem $event
     * @return void
     */
    public function updateDiscountTotalOnRemove(OrderItem $event)
    {
        $this->updateDiscountTotal($event, Commerce::EVENT_ORDERITEM_REMOVED);
    }
}
