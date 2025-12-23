<?php

namespace modmore\Commerce\Admin\Modules\Customers;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Registered extends Page
{
    public $key = 'customers';
    public $title = 'commerce.module.customers';
    public static $permissions = ['commerce', 'commerce_customers'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget(new RegisteredGrid($this->commerce));
        $this->addSection($section);
        return $this;
    }
}
