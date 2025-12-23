<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'configuration/delivery_types/update';
    public $title = 'commerce.delivery_types.edit';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_delivery_types'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comDeliveryType', ['id' => $objectId, 'removed' => false]);

        if ($exists) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
