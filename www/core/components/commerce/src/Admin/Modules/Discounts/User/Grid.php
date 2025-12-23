<?php

namespace modmore\Commerce\Admin\Modules\Discounts\User;

use MODX\Revolution\modUser;

class Grid extends \modmore\Commerce\Admin\Modules\Discounts\Grid
{
    protected $classKey = 'comUserDiscount';
    protected $classKeyAction = 'user_discounts';

    public function prepareItem(\comDiscount $discount)
    {
        $item = parent::prepareItem($discount);

        $target = $discount->get('target');
        $user = $this->adapter->getObject('modUser', ['id' => $target]);
        if ($user instanceof \modUser || $user instanceof modUser) {
            $item['target'] = $this->encode($user->get('username')) . ' (#' . $item['target'] . ')';
        } elseif ($target === 0) {
            $item['target'] = '(' . $this->adapter->lexicon('anonymous') . ')';
        }
        return $item;
    }
}
