<?php

namespace modmore\Commerce\Admin\Configuration\Currencies;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'configuration/currencies/create';
    public $title = 'commerce.add_currency';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_currencies'];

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
