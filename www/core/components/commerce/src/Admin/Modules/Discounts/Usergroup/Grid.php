<?php

namespace modmore\Commerce\Admin\Modules\Discounts\Usergroup;

use MODX\Revolution\modUserGroup;

class Grid extends \modmore\Commerce\Admin\Modules\Discounts\Grid
{
    protected $classKey = 'comUserGroupDiscount';
    protected $classKeyAction = 'usergroup_discounts';

    public function prepareItem(\comDiscount $discount)
    {
        $item = parent::prepareItem($discount);

        $group = $this->adapter->getObject('modUserGroup', ['id' => $discount->get('target')]);
        if ($group instanceof \modUserGroup || $group instanceof modUserGroup) {
            $item['target'] = $this->encode($group->get('name')) . ' (#' . $item['target'] . ')';
        }
        return $item;
    }
}
