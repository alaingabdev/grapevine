<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Overview extends Page
{
    public $key = 'configuration/delivery_types';
    public $title = 'commerce.delivery_types';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_delivery_types'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Grid($this->commerce))->setUp());
        $this->addSection($section);
        return $this;
    }
}
