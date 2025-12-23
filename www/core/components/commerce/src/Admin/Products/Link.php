<?php

namespace modmore\Commerce\Admin\Products;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Link extends Page
{
    public $key = 'link-product';
    public $title = 'commerce.productstv.link_product';

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget(new LinkGrid($this->commerce));
        $this->addSection($section);
        return $this;
    }
}
