<?php

namespace modmore\Commerce\Frontend\Requirements;

class Paid extends Requirement
{
    public function isMet(\comOrder $order)
    {
        // All paid up? Then yes!
        if ($order->get('total_due') === 0) {
            return true;
        }

        // Authorized for (at least) the total due? Also fine!
        if ($order->get('total_authorized') >= $order->get('total_due')) {
            return true;
        }

        // Try again.
        return false;
    }
}
