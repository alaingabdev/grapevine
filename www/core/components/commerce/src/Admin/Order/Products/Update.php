<?php

namespace modmore\Commerce\Admin\Order\Products;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'order/products/update';
    public $title = 'commerce.orderitem.edit';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_items'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comOrderItem', ['id' => $objectId, 'order' => (int)$this->getOption('order')]);

        if ($exists) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId, 'order' => (int)$this->getOption('order')]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
