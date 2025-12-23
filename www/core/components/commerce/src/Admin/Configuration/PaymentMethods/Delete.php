<?php

namespace modmore\Commerce\Admin\Configuration\PaymentMethods;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/payment_methods/update';
    public $title = 'commerce.delete_payment_method';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_payment_methods'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comPaymentMethod', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_payment_method_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comPaymentMethod');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/payment_methods/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Payment method not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
