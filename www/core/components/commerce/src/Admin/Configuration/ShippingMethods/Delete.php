<?php

namespace modmore\Commerce\Admin\Configuration\ShippingMethods;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/shipping_methods/delete';
    public $title = 'commerce.shippingmethods.delete';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_shipping_methods'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comShippingMethod', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.shippingmethods.delete_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comShippingMethod');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/shipping_methods/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Shipping method not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
