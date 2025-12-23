<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Overview extends Page
{
    public $key = 'configuration/tax_groups/rules';
    public $title = 'commerce.tax_rules';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];
    /** @var \comTaxGroup */
    protected $group;

    public function setUp()
    {
        $this->group = $this->adapter->getObject('comTaxGroup', ['id' => (int)$this->getOption('group', 0)]);
        if ($this->group instanceof \comTaxGroup) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->getTitle()
            ]);
            $section->addWidget((new Grid($this->commerce, ['group' => $this->group->get('id')]))->setUp());
            $this->addSection($section);
        }

        return $this;
    }

    public function getTitle()
    {
        if ($this->group) {
            return $this->adapter->lexicon($this->title) . ' &raquo; ' . $this->group->get('name');
        }
        return $this->adapter->lexicon($this->title);
    }

    public function getSubMenuActiveKey()
    {
        return 'configuration/tax_groups';
    }
}
