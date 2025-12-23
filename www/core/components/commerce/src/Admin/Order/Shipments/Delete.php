<?php

namespace modmore\Commerce\Admin\Order\Shipments;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;

class Delete extends Page
{
    public $key = 'order/shipments/delete';
    public $title = 'commerce.orderitem.delete';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_items'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comOrderShipment', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object instanceof \comOrderShipment) {
            $order = $object->getOrder();
            if (!$order) {
                return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
            }

            if (!in_array($order->getState(), [\comOrder::STATE_CART, \comOrder::STATE_PROCESSING], true)) {
                return $this->returnError($this->adapter->lexicon('commerce.shipment.cant_edit'));
            }

            if ($this->adapter->getCount('comOrderItem', ['shipment' => $object->get('id')]) > 0) {
                return $this->returnError($this->adapter->lexicon('commerce.shipment.still_in_use'));
            }

            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.shipment.delete'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comOrderShipment');
            $widget->setFormAction($this->adapter->makeAdminUrl('order/shipments/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
