<?php

namespace modmore\Commerce\Modules\Pricing;

use modmore\Commerce\Events\Admin\PriceTypes;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Pricing\PriceType\UserGroup;
use modmore\Commerce\Dispatcher\EventDispatcher;

class PriceTypeUserGroup extends BaseModule
{
    public function getName(): string
    {
        return 'commerce.module.usergroup_price_type';
    }

    public function getDescription(): string
    {
        return 'commerce.module.usergroup_price_type.description';
    }

    public function getAuthor(): string
    {
        return 'modmore';
    }

    public function initialize(EventDispatcher $dispatcher): void
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_PRICE_TYPES, [$this, 'registerPriceType']);
    }

    public function registerPriceType(PriceTypes $event): void
    {
        $event->addPriceType(UserGroup::class);
    }
}
