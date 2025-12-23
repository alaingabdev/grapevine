<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'configuration/tax_groups/rules/update';
    public $title = 'commerce.edit_tax_rule';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comTaxRule', ['id' => $objectId]);

        if ($exists) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->getTitle()
            ]);
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId, 'group' => (int)$this->getOption('group', 0)]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
