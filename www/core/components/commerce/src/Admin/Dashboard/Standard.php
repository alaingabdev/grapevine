<?php

namespace modmore\Commerce\Admin\Dashboard;

use modmore\Commerce\Admin\Page;

class Standard extends Page
{
    public $key = 'dashboard';
    public $title = 'commerce.dashboard';

    public function setUp()
    {
        $this->addSection((new DashboardSection($this->commerce))->setUp());
        return $this;
    }
}
