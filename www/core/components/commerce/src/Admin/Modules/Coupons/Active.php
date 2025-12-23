<?php

namespace modmore\Commerce\Admin\Modules\Coupons;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Active extends Page
{
    public $key = 'discounts/coupons';
    public $title = 'commerce.coupons';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_coupons'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget(new Grid($this->commerce, ['active' => true]));
        $this->addSection($section);
        return $this;
    }
}
