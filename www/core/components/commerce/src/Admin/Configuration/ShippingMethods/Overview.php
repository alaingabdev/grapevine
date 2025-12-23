<?php

namespace modmore\Commerce\Admin\Configuration\ShippingMethods;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Overview extends Page
{
    public $key = 'configuration/shipping_methods';
    public $title = 'commerce.shippingmethods';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_shipping_methods'];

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
