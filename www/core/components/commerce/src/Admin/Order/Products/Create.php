<?php

namespace modmore\Commerce\Admin\Order\Products;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'order/product/create';
    public $title = 'commerce.product.add';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_items'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, [
            'id' => 0,
            'order' => (int)$this->getOption('order')
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
