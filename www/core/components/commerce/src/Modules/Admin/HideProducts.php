<?php

namespace modmore\Commerce\Modules\Admin;

use modmore\Commerce\Events\Admin\TopNavMenu as TopNavMenuEvent;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class HideProducts extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.hideproducts';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.hideproducts.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_MENU, array($this, 'removeProductsTab'));
    }

    public function removeProductsTab(TopNavMenuEvent $event)
    {
        $items = $event->getItems();

        if (array_key_exists('products', $items)) {
            unset($items['products']);
        }

        $event->setItems($items);
    }
}
