<?php

namespace modmore\Commerce\Admin\Modules\Coupons;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Expired extends Page
{
    public $key = 'discounts/coupons/expired';
    public $title = 'commerce.expired_coupons';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_coupons'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget(new Grid($this->commerce, ['expired' => true]));
        $this->addSection($section);
        return $this;
    }
}
