<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/delivery_types/delete';
    public $title = 'commerce.delivery_types.delete';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_delivery_types'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comDeliveryType', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delivery_types.delete_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comDeliveryType');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/delivery_types/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Delivery type not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
