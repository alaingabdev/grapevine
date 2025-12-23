<?php

namespace modmore\Commerce\Admin\Configuration\Modules;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Overview extends Page
{
    public $key = 'configuration/modules';
    public $title = 'commerce.menu.configuration_modules';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_modules'];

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
