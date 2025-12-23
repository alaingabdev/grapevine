<?php

namespace modmore\Commerce\Admin\Order\Shipments;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Update extends Page
{
    public $key = 'order/shipments/update';
    public $title = 'commerce.shipment.edit';
    public static $permissions = ['commerce', 'commerce_order']; // @todo maybe add separate shipment permissions

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comOrderShipment', ['id' => $objectId, 'order' => (int)$this->getOption('order')]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($exists) {
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId, 'order' => (int)$this->getOption('order')]))->setUp());
            $this->addSection($section);
            return $this;
        }
        return $this->returnError('Shipment not found');
    }
}
