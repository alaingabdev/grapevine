<?php

/**
 * EU VAT Module for Commerce
 *
 * This module will calculate the VAT rate for a product, given the EU VAT regulations of 2015. This primarily affects
 * digital products (software, ebooks etc) as for physical goods you would typically calculate the local VAT rate,
 * rather than the recipients' VAT rate.
 */

namespace modmore\Commerce\Modules\Taxes;

use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class EUVat extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.euvat';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.euvat.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_RATE_PROVIDERS, [$this, 'registerRateProvider']);
    }

    public function registerRateProvider(\modmore\Commerce\Events\RateProvider $event)
    {
        $event->addProvider(\modmore\Commerce\Taxes\EUVat::class, $this->adapter->lexicon('commerce.rate_provider.euvat'));
    }
}
