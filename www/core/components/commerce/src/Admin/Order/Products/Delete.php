<?php

namespace modmore\Commerce\Admin\Order\Products;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'order/products/delete';
    public $title = 'commerce.orderitem.delete';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_items'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comOrderItem', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteForm($this->commerce, [
                'title' => 'commerce.orderitem.delete'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comOrderItem');
            $widget->setFormAction($this->adapter->makeAdminUrl('order/items/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Order item not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
