<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Frontend\Requirements\CompletedOrder;

class ThankYou extends Step
{
    public function process(array $data = array())
    {
        // Remove order references from the session and cookie, so that a next request to the checkout goes back to the cart
        $this->order->forgetOrderId();
        // Output the thank you page
        $this->checkout->output($this, 'frontend/checkout/thank-you.twig');
    }

    protected function loadRequirements()
    {
        return [
            new CompletedOrder(),
        ];
    }
}
