<?php

namespace modmore\Commerce\Admin\Modules\Coupons\Usage;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Overview extends Page
{
    public $key = 'discounts/coupons/usage';
    public $title = 'commerce.coupon_usage';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_coupons'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $filters = [];
        if ($coupon = (int)$this->getOption('coupon')) {
            $filters['coupon'] = $coupon;
        }
        if ($user = (int)$this->getOption('user')) {
            $filters['user'] = $user;
        }
        if ($order = (int)$this->getOption('order')) {
            $filters['order'] = $order;
        }
        $section->addWidget(new Grid($this->commerce, $filters));
        $this->addSection($section);
        return $this;
    }
}
