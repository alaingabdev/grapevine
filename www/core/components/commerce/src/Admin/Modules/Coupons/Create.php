<?php

namespace modmore\Commerce\Admin\Modules\Coupons;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'discounts/coupons/create';
    public $title = 'commerce.add_coupon';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_coupons'];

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
