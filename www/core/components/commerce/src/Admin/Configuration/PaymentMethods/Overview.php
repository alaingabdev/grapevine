<?php

namespace modmore\Commerce\Admin\Configuration\PaymentMethods;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Overview extends Page
{
    public $key = 'configuration/payment_methods';
    public $title = 'commerce.menu.configuration_payment_methods';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_payment_methods'];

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
