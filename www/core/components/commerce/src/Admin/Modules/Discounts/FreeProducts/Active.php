<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Active extends Page
{
    protected $classKey = 'comFreeProductDiscount';
    public $key = 'discounts/free_products';
    public $title = 'commerce.free_products';
    public static $permissions = ['commerce', 'commerce_discounts']; // @todo permissions for free products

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
