<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/tax_groups/delete';
    public $title = 'commerce.delete_tax_group';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comTaxGroup', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_tax_group_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comTaxGroup');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/tax_groups/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Tax group not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
