<?php

namespace modmore\Commerce\Admin\Order\Shipments;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'order/shipments/create';
    public $title = 'commerce.shipment.add';
    public static $permissions = ['commerce', 'commerce_order']; // @todo maybe add separate shipment permissions

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, [
            'id' => 0,
            'order' => (int)$this->getOption('order'),
            'test' => $this->commerce->isTestMode(),
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
