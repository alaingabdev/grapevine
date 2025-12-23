<?php

namespace modmore\Commerce\Frontend\Requirements;

use MODX\Revolution\modUser;

class User extends Requirement
{
    public function isMet(\comOrder $order)
    {
        $userId = $order->get('user');
        $user = $order->adapter->getObject('modUser', ['id' => $userId]);
        return $user instanceof \modUser || $user instanceof modUser;
    }
}
