<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'configuration/tax_groups/rules/create';
    public $title = 'commerce.add_tax_rule';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, ['id' => 0, 'group' => (int)$this->getOption('group', 0)]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
