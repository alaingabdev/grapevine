<?php

namespace modmore\Commerce\Admin\Modules\Discounts\Usergroup;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Active extends Page
{
    protected $classKey = 'comUserGroupDiscount';
    public $key = 'discounts/usergroup_discounts';
    public $title = 'commerce.usergroup_discounts';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_usergroup'];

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
