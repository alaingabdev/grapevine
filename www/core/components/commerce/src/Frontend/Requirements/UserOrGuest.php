<?php

namespace modmore\Commerce\Frontend\Requirements;

use MODX\Revolution\modUser;

class UserOrGuest extends Requirement
{
    public function isMet(\comOrder $order)
    {
        $userId = $order->get('user');
        $user = $order->adapter->getObject('modUser', ['id' => $userId]);
        if ($user instanceof \modUser || $user instanceof modUser) {
            return true;
        }

        return (bool)$order->getProperty('guest_checkout', false);
    }
}
