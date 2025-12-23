<?php

namespace modmore\Commerce\Modules\Pricing;

use modmore\Commerce\Events\Admin\PriceTypes;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Pricing\PriceType\PercentageSale;
use modmore\Commerce\Dispatcher\EventDispatcher;

class PriceTypePercentageSale extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.percentage_sale_price_type';
    }

    public function getDescription()
    {
        return 'commerce.module.percentage_sale_price_type.description';
    }

    public function getAuthor()
    {
        return 'modmore';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_PRICE_TYPES, [$this, 'registerPriceType']);
    }

    public function registerPriceType(PriceTypes $event)
    {
        $event->addPriceType(PercentageSale::class);
    }
}
