<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'order/create';
    public $title = 'commerce.order.create';
    public static $permissions = ['commerce', 'commerce_orders', 'commerce_order_manual_create'];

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
