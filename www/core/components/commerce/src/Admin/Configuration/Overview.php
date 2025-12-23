<?php

namespace modmore\Commerce\Admin\Configuration;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Overview extends Page
{
    public $key = 'configuration';
    public $title = 'commerce.menu.configuration';
    public static $permissions = ['commerce','commerce_config'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Checklist($this->commerce))->setUp());
        $this->addSection($section);
        return $this;
    }
}
