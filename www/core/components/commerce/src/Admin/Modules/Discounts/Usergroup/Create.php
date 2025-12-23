<?php

namespace modmore\Commerce\Admin\Modules\Discounts\Usergroup;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'discounts/usergroup_discounts/create';
    public $title = 'commerce.add_discount.comUserGroupDiscount';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_usergroup'];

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
