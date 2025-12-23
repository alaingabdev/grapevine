<?php

namespace modmore\Commerce\Admin\Modules\Customers;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Guests extends Page
{
    public $key = 'customers/guests';
    public $title = 'commerce.module.customers.guests';
    public static $permissions = ['commerce', 'commerce_customers'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget(new GuestsGrid($this->commerce));
        $this->addSection($section);
        return $this;
    }
}
