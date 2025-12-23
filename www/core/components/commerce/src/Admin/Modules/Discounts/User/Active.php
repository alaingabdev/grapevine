<?php

namespace modmore\Commerce\Admin\Modules\Discounts\User;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Active extends Page
{
    protected $classKey = 'comUserDiscount';
    public $key = 'discounts/user_discounts';
    public $title = 'commerce.user_discounts';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_user'];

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
