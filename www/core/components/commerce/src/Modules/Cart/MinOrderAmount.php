<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Frontend\Checkout\Process;
use modmore\Commerce\Frontend\Steps\Cart;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class MinOrderAmount extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.minorderamount';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.minorderamount.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'checkMinimumOrderAmount'));
    }

    public function checkMinimumOrderAmount(Checkout $event)
    {
        // Always allow the cart step to process
        $step = $event->getStep();
        if ($step instanceof Cart) {
            return;
        }

        $order = $event->getOrder();
        $response = $event->getResponse();
        $process = $event->getProcess();

        // Check if we hit the minimum order amount
        $minimum = $this->getConfig('minimum_amount', 0);
        $total = $order->get('total');
        if ($minimum > 0 && $total < $minimum) {
            // If we didn't, set a message, and redirect back to the cart.
            $response->addError($this->adapter->lexicon('commerce.module.minorderamount.min_not_reached', ['min' => $this->commerce->formatValue($minimum, 'financial')]));
            $response->setRedirect($process->getStepLink('cart'));
        }
    }


    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new NumberField($this->commerce, [
            'name' => 'properties[minimum_amount]',
            'label' => $this->adapter->lexicon('commerce.module.minorderamount.minimum_amount'),
            'description' => $this->adapter->lexicon('commerce.module.minorderamount.minimum_amount.description'),
            'input_class' => 'commerce-field-currency',
            'value' => $module->getProperty('minimum_amount')
        ]);

        return $fields;
    }
}
