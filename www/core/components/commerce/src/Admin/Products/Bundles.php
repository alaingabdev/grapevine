<?php

namespace modmore\Commerce\Admin\Products;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Bundles extends Page
{
    public $key = 'products/bundles';
    public $title = 'commerce.bundle_products';
    public static $permissions = ['commerce', 'commerce_products'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget(new Grid($this->commerce, ['bundles' => true]));
        $this->addSection($section);
        return $this;
    }
}
