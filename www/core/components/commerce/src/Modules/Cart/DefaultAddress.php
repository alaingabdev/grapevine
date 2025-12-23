<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Admin\Widgets\Form\CountryField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Events\Order;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class DefaultAddress extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.defaultaddress';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.defaultaddress.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'processEvent'));
        $dispatcher->addListener(\Commerce::EVENT_ORDER_BEFORE_CALCULATE, array($this, 'processCalculateEvent'));
    }

    public function processCalculateEvent(Order $event)
    {
        $this->setExpectedAddress($event->getOrder());
    }

    public function processEvent(Checkout $event)
    {
        $this->setExpectedAddress($event->getOrder());
    }

    private function setExpectedAddress(\comOrder $order)
    {
        $defaultCountry = $this->getConfig('default_country');
        $defaultState = $this->getConfig('default_state');
        if (!$order->hasAddress()) {
            $order->setExpectedAddress([
                'state' => $defaultState,
                'country' => $defaultCountry,
            ]);
        }
    }

    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new CountryField($this->commerce, [
            'name' => 'properties[default_country]',
            'label' => $this->adapter->lexicon('commerce.module.defaultaddress.default_country'),
            'description' => $this->adapter->lexicon('commerce.module.defaultaddress.default_country.description'),
            'value' => $module->getProperty('default_country')
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[default_state]',
            'label' => $this->adapter->lexicon('commerce.module.defaultaddress.default_state'),
            'description' => $this->adapter->lexicon('commerce.module.defaultaddress.default_state.description'),
            'value' => $module->getProperty('default_state')
        ]);

        return $fields;
    }
}
