<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'discounts/free_products/create';
    public $title = 'commerce.add_discount.comFreeProductDiscount';
    public static $permissions = ['commerce', 'commerce_discounts']; //@todo user perms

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
