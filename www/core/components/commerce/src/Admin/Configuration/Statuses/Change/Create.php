<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'configuration/statuses/change/create';
    public $title = 'commerce.status.add_change';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, ['id' => 0]))->setUp());
        $this->addSection($section);
        return $this;
    }

    public function getSubMenuActiveKey()
    {
        return 'configuration/statuses';
    }
}
