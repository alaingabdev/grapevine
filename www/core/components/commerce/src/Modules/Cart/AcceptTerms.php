<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Frontend\Steps\Address;
use modmore\Commerce\Frontend\Steps\Cart;
use modmore\Commerce\Frontend\Steps\Payment;
use modmore\Commerce\Frontend\Steps\Shipping;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class AcceptTerms extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.acceptterms';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.acceptterms.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'checkAcceptedTerms'));
    }



    public function checkAcceptedTerms(Checkout $event)
    {
        // Only check the step selected in module configuration
        $step = $event->getStep();
        $step->setPlaceholder('module_accept_terms_enabled', true);
        $step->setPlaceholder('module_accept_terms_step', $this->getConfig('step', 'payment'));

        $resource = (int)$this->getConfig('resource');
        if (!empty($resource) && $resource > 0) {
            $step->setPlaceholder('module_accept_terms_url', $this->adapter->makeResourceUrl($this->getConfig('resource')));
        }

        if ($event->getStepKey() !== $this->getConfig('step', 'payment')) {
            return;
        }

        // Only enforce for draft orders
        $order = $event->getOrder();
        if ($order->getState() !== \comOrder::STATE_CART) {
            return;
        }

        // Check if we already accepted them
        if ($order->getProperty('accepted_terms')) {
            $step->setPlaceholder('module_accept_terms_accepted', true);
            return;
        }

        // If we have the accepted value, save it to the order and return.
        $accepted = (bool)$event->getDataKey('accept_terms', false);
        if ($accepted) {
            $order->setProperty('accepted_terms', true);
            $order->save();
            return;
        }

        // If the terms are not yet accepted, we'll have to cancel some processing
        switch (get_class($step)) {
            case Payment::class:
                $this->preventProgression($event, 'choose_payment_method');
                return;

            case Shipping::class:
                $this->preventProgression($event, 'set_shipping_method');
                return;

            case Address::class:
                $this->preventProgression($event, 'add_address');
                return;

            case Cart::class:
                $this->preventProgression($event, 'checkout');
                return;
        }
    }

    protected function preventProgression(Checkout $event, string $key)
    {
        $value = $event->getDataKey($key);
        if ($value > 0) {
            $data = $event->getData();
            unset($data[$key]);
            $event->setData($data);

            $response = $event->getResponse();
            $response->addError($this->adapter->lexicon('commerce.module.acceptterms.error'));
        }
    }

    public function getModuleConfiguration(\comModule $module): array
    {
        $fields = [];

        $fields[] = new NumberField($this->commerce, [
            'name' => 'properties[resource]',
            'label' => $this->adapter->lexicon('commerce.module.acceptterms.resource'),
            'description' => $this->adapter->lexicon('commerce.module.acceptterms.resource.description'),
            'value' => $module->getProperty('resource')
        ]);
        $fields[] = new SelectField($this->commerce, [
            'name' => 'properties[step]',
            'label' => $this->adapter->lexicon('commerce.module.acceptterms.step'),
            'description' => $this->adapter->lexicon('commerce.module.acceptterms.step.description'),
            'value' => $module->getProperty('step', 'payment'),
            'options' => [
                [
                    'value' => 'cart',
                    'label' => $this->adapter->lexicon('checkout.step_cart'),
                ],
                [
                    'value' => 'address',
                    'label' => $this->adapter->lexicon('checkout.step_address'),
                ],
                [
                    'value' => 'shipping',
                    'label' => $this->adapter->lexicon('checkout.step_shipping'),
                ],
                [
                    'value' => 'payment',
                    'label' => $this->adapter->lexicon('checkout.step_payment'),
                ]
            ],
        ]);

        return $fields;
    }
}
