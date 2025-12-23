<?php

namespace modmore\Commerce\Frontend\Checkout;

use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Frontend\Steps\Account;
use modmore\Commerce\Frontend\Steps\Address;
use modmore\Commerce\Frontend\Steps\Cart;
use modmore\Commerce\Frontend\Steps\Payment;
use modmore\Commerce\Frontend\Steps\Shipping;
use modmore\Commerce\Frontend\Steps\ThankYou;

class Standard extends Process
{
    protected function defineSteps()
    {
        $steps = [];

        // Always have the cart
        $steps['cart'] = new Cart($this);

        // Check if an account is required or if the account step should be visible
        $requiresAccount = $this->adapter->getOption('commerce.checkout_requires_account', null, false);
        $showAccountStep = $this->adapter->getOption('commerce.checkout_show_account_step', null, true);
        if ($requiresAccount || $showAccountStep) {
            $steps['account'] = new Account($this, ['allowGuestCheckout' => !$requiresAccount]);
        }

        $showShipping = $this->showShippingStep();

        // If we need the account, add requireUser to the remaining steps
        if ($requiresAccount) {
            $steps['address'] = new Address($this, ['requireUser' => true]);
            if ($showShipping) {
                $steps['shipping'] = new Shipping($this, ['requireUser' => true]);
            }
            $steps['payment'] = new Payment($this, ['requireUser' => true]);
            $steps['thank-you'] = new ThankYou($this, ['requireUser' => true]);
        }
        // If we don't need an account, allow guest checkout, and just set the other bits.
        else {
            $this->order->setProperty('guest_checkout', true);
            $steps['address'] = new Address($this);
            if ($showShipping) {
                $steps['shipping'] = new Shipping($this);
            }
            $steps['payment'] = new Payment($this);
            $steps['thank-you'] = new ThankYou($this);
        }

        return $steps;
    }

    public function showShippingStep()
    {
        $shippingStep = [];
        $shipments = $this->order->getShipments();
        foreach ($shipments as $shipment) {
            $deliveryType = $shipment->getDeliveryType();
            if ($deliveryType instanceof \comDeliveryType) {
                $shippingStep[] = $deliveryType->get('shipping_step');
            }
        }
        $shippingStep = array_unique($shippingStep);
        $strategy = \comDeliveryType::SHIPPING_STEP_DEPENDS;
        if (count($shippingStep) > 1) {
            if (in_array(\comDeliveryType::SHIPPING_STEP_REQUIRED, $shippingStep, true)) {
                $strategy = \comDeliveryType::SHIPPING_STEP_REQUIRED;
            }
        } else {
            $strategy = reset($shippingStep);
        }

        switch ($strategy) {
            case \comDeliveryType::SHIPPING_STEP_REQUIRED:
                return true;

            case \comDeliveryType::SHIPPING_STEP_NEVER:
                return false;

            case \comDeliveryType::SHIPPING_STEP_DEPENDS:
            default:
                foreach ($shipments as $shipment) {
                    $methods = $shipment->getAvailableShippingMethods();
                    if (count($methods) !== 1) {
                        return true;
                    }
                }

                return false;
        }
    }
}
