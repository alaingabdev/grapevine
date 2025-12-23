<?php

namespace modmore\Commerce\Modules\Discounts;

use modmore\Commerce\Events\Admin\GeneratorEvent;
use modmore\Commerce\Events\Admin\TopNavMenu as TopNavMenuEvent;
use modmore\Commerce\Events\OrderItem;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Modules\BaseModule;
use MODX\Revolution\modUser;
use modmore\Commerce\Dispatcher\EventDispatcher;

class UserDiscount extends BaseModule
{
    /** @var Response|null */
    protected $response;

    public function getName()
    {
        return 'commerce.module.user_discount';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.user_discount.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        // Ensure the module is only accessible from the dashboard if the user has the necessary permissions
        if ($this->adapter->hasPermission('commerce_discounts')) {
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_INIT_GENERATOR, [$this, 'initGenerator']);
            $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_MENU, [$this, 'loadMenuItem']);
        }

        $dispatcher->addListener(\Commerce::EVENT_ORDERITEM_BEFORE_CALCULATE, [$this, 'calculateItemDiscount']);
    }

    public function initGenerator(GeneratorEvent $event)
    {
        $generator = $event->getGenerator();

        if ($this->adapter->hasPermission('commerce_discounts_user')) {
            $generator->addPage('discounts/user_discounts', '\modmore\Commerce\Admin\Modules\Discounts\User\Active');
            $generator->addPage('discounts/user_discounts/create', '\modmore\Commerce\Admin\Modules\Discounts\User\Create');
            $generator->addPage('discounts/user_discounts/update', '\modmore\Commerce\Admin\Modules\Discounts\User\Update');
            $generator->addPage('discounts/user_discounts/delete', '\modmore\Commerce\Admin\Modules\Discounts\User\Delete');
        }

        if ($this->adapter->hasPermission('commerce_discounts_usergroup')) {
            $generator->addPage('discounts/usergroup_discounts', '\modmore\Commerce\Admin\Modules\Discounts\Usergroup\Active');
            $generator->addPage('discounts/usergroup_discounts/create', '\modmore\Commerce\Admin\Modules\Discounts\Usergroup\Create');
            $generator->addPage('discounts/usergroup_discounts/update', '\modmore\Commerce\Admin\Modules\Discounts\Usergroup\Update');
            $generator->addPage('discounts/usergroup_discounts/delete', '\modmore\Commerce\Admin\Modules\Discounts\Usergroup\Delete');
        }
    }

    public function loadMenuItem(TopNavMenuEvent $event)
    {
        $items = $event->getItems();

        if ($this->adapter->hasPermission('commerce_discounts_user')) {
            $items['discounts']['submenu'][] = [
                'name' => $this->adapter->lexicon('commerce.user_discounts'),
                'key' => 'discounts/user_discounts',
                'link' => $this->adapter->makeAdminUrl('discounts/user_discounts'),
                'icon' => 'icon-user',
            ];
        }

        if ($this->adapter->hasPermission('commerce_discounts_usergroup')) {
            $items['discounts']['submenu'][] = [
                'name' => $this->adapter->lexicon('commerce.usergroup_discounts'),
                'key' => 'discounts/usergroup_discounts',
                'link' => $this->adapter->makeAdminUrl('discounts/usergroup_discounts'),
                'icon' => 'icon-users',
            ];
        }

        $event->setItems($items);
    }

    public function calculateItemDiscount(OrderItem $event)
    {
        // Check if we have an order
        $order = $event->getOrder();
        if (!$order) {
            return;
        }

        // and that the order is still in cart/pending state
        if ($order->isPaid() || $order->getState() !== \comOrder::STATE_CART) {
            return;
        }

        $userId = $order instanceof \comOrder ? $order->get('user') : 0;

        $item = $event->getItem();

        $c = $this->adapter->newQuery('comUserDiscount');
        $c->where([
            'class_key' => 'comUserDiscount',
            [
                'target:=' => $userId,
                'OR:target:=' => 0 // Make sure we include discounts targeted at anonymous users, even if user is not.
            ]
        ]);

        /** @var \comUserDiscount $discount */
        foreach ($this->adapter->getIterator('comUserDiscount', $c) as $discount) {
            // Make sure discounts from anonymous users are removed if the user is not anonymous.
            if ($discount->get('target') === 0 && $userId !== 0) {
                $discount->removeFromItem($item);
                continue;
            }

            $applicable = $discount->isAvailableForOrder($order, $item);
            if ($applicable === true) {
                $discount->applyPercentageToItem($item);
            } else {
                $discount->removeFromItem($item);
            }
        }

        $user = $this->adapter->getObject(\modUser::class, ['id' => $userId]);
        if ($user instanceof \modUser || $user instanceof modUser) {
            $groups = $user->getUserGroups();
            if (count($groups) > 0) {
                $c = $this->adapter->newQuery('comUserGroupDiscount');
                $c->where([
                    'class_key' => 'comUserGroupDiscount',
                    'target:IN' => $groups,
                ]);

                /** @var \comUserGroupDiscount $discount */
                foreach ($this->adapter->getIterator('comUserGroupDiscount', $c) as $discount) {
                    $applicable = $discount->isAvailableForOrder($order, $item);
                    if ($applicable === true) {
                        $discount->applyPercentageToItem($item);
                    } else {
                        $discount->removeFromItem($item);
                    }
                }
            }
        }
    }
}
