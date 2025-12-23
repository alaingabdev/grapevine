<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'configuration/delivery_types/create';
    public $title = 'commerce.delivery_types.add';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_delivery_types'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, ['id' => 0]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
