<?php

namespace modmore\Commerce\Admin\Matrix;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Create extends Page
{
    public $key = 'matrix/create';
    public $title = 'commerce.matrix.create';

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, []))->setUp());
        $this->addSection($section);
        return $this;
    }
}
