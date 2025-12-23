<?php

namespace modmore\Commerce\Admin\Order\Items;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

class Update extends Page
{
    public $key = 'order/item/update';
    public $title = 'commerce.orderitem.edit';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_items'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $orderItem = $this->adapter->getObject('comOrderItem', ['id' => $objectId, 'order' => (int)$this->getOption('order')]);

        if ($orderItem) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);

            // Display a warning at the top of the window if a product is linked.
            if ($orderItem->get('product') > 0) {
                $section->addWidget((new HtmlWidget($this->commerce, [
                    'html' => $this->commerce->view()->render('admin/orders/fields/warning.twig')
                ]))->setUp());
            }

            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId, 'order' => (int)$this->getOption('order')]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
