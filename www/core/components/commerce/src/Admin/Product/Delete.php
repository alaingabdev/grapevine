<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'product/delete';
    public $title = 'commerce.product.delete';
    public static $permissions = ['commerce', 'commerce_products'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comProduct', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteForm($this->commerce, [
                'title' => 'commerce.product.delete_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey(\comProduct::class);
            $widget->setFormAction($this->adapter->makeAdminUrl('product/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Product not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
