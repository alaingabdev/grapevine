<?php

/**
 * TaxJar module for Commerce
 *
 * This module automatically calculates sales tax in the US. Requires a TaxJar account + subscription.
 */

namespace modmore\Commerce\Modules\Taxes;

use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class TaxJar extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.taxjar';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.taxjar.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_RATE_PROVIDERS, [$this, 'registerRateProvider']);
    }

    public function registerRateProvider(\modmore\Commerce\Events\RateProvider $event)
    {
        $event->addProvider(\modmore\Commerce\Taxes\TaxJar::class, $this->adapter->lexicon('commerce.rate_provider.taxjar'));
    }
}
