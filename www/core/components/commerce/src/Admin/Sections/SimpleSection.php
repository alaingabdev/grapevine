<?php

namespace modmore\Commerce\Admin\Sections;

use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Widgets\TopNavMenu;

class SimpleSection extends Section
{
    public $key = '';
    public $title = '';

    public function setUp(array $options = array())
    {
        return $this;
    }
}
