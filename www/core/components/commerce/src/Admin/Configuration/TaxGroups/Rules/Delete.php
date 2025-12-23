<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/tax_groups/rules/delete';
    public $title = 'commerce.delete_tax_rule';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comTaxRule', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_tax_rule_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comTaxRule');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/tax_groups/rules/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Tax rule not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
