<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Frontend\Requirements\ConceptOrder;

class Account extends Step
{
    public function process(array $data = array())
    {
        $user = $this->adapter->getUser();
        if ($user && $user->get('id') > 0 && $this->order->get('user') > 0) {
            $this->response->setRedirect($this->checkout->getStepLink());
        }

        if (array_key_exists('allowGuestCheckout', $this->options) && true === $this->options['allowGuestCheckout']) {
            if (array_key_exists('set_guest_checkout', $data) && $data['set_guest_checkout']) {
                $this->order->setProperty('guest_checkout', true);
                $this->order->save();
                $this->order->log('commerce.log.guest_checkout', false);
                $this->response->setRedirect($this->checkout->getStepLink());
            }
            $this->setPlaceholder('allow_guest_checkout', true);
        }

        // Output the result
        $this->checkout->output($this, 'frontend/checkout/account.twig');
    }

    protected function loadRequirements()
    {
        return [
            new ConceptOrder()
        ];
    }
}
