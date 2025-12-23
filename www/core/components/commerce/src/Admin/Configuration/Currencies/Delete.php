<?php

namespace modmore\Commerce\Admin\Configuration\Currencies;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/currencies/delete';
    public $title = 'commerce.delete_currency';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_currencies'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comCurrency', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_currency_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comCurrency');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/currencies/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Currency not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
