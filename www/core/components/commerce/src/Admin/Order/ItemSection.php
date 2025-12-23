<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Events\Admin\OrderItemDetail;
use modmore\Commerce\Events\Admin\ShipmentActions;

class ItemSection extends Section
{
    public $priority = 10;
    public $key = 'items_section';
    public $title = 'commerce.items';

    /** @var \comOrder */
    protected $order;

    public function setUp()
    {
        $this->order = $this->getOption('order');

        $phs = [
            'order' => $this->order->toArray(),
            'taxes' => $this->order->getTaxTotals(),
            'items' => [],
            'shipments' => [],
            'showDeliveryType' => $this->adapter->getCount('comDeliveryType', ['removed' => false]) > 1,
        ];

        $c = $this->adapter->newQuery('comOrderShipment');
        $c->leftJoin('comShippingMethod', 'Method');
        $c->leftJoin('comDeliveryType', 'DeliveryType');
        $c->select($this->adapter->getSelectColumns('comOrderShipment', 'comOrderShipment'));
        $c->select($this->adapter->getSelectColumns('comShippingMethod', 'Method', 'method_', ['id', 'name', 'removed']));
        $c->select($this->adapter->getSelectColumns('comDeliveryType', 'DeliveryType', 'deliverytype_', ['id', 'name', 'removed']));
        $c->where([
            'order' => $this->order->get('id'),
        ]);
        $c->sortby('id', 'ASC');

        /** @var \comOrderShipment $shipment */
        foreach ($this->adapter->getIterator('comOrderShipment', $c) as $shipment) {
            $sa = $shipment->toArray('', false, true);
            $sa['weight_formatted'] = (string)$shipment->getWeight();

            $rowspan = 0;
            $sa['actions'] = $this->getShipmentActions($shipment);
            $sa['meta_list'] = $shipment->getShipmentDetails();
            $sa['tracking_url'] = $shipment->getTrackingURL();

            // Fetch the related items
            $sa['items'] = [];
            $co = $this->adapter->newQuery('comOrderItem');
            $co->where([
                'order' => $this->order->get('id'),
                'shipment' => $shipment->get('id')
            ]);
            $co->sortby('idx', 'ASC');

            /** @var \comOrderItem $item */
            foreach ($this->adapter->getIterator('comOrderItem', $co) as $item) {
                $ia = $this->prepareItemArray($item);
                $sa['items'][] = $ia;

                $rowspan++;
                if ($ia['detail_row'] !== '') {
                    $rowspan++;
                }
            }

            $sa['rowspan'] = max(1, $rowspan);
            $phs['shipments'][] = $sa;
        }

        $this->addWidget(new HtmlWidget($this->commerce, [
            'html' => $this->commerce->view()->render('admin/orders/detail/items.twig', $phs),
        ]));

        return $this;
    }

    private function prepareItemArray(\comOrderItem $item)
    {
        $a = $item->toArray();

        $a['detail_row'] = '';
        if ($product = $item->getProduct()) {
            $a['product'] = $product->toArray();
            $a['detail_row'] .= $product->getOrderDetailRow($item);
        }

        /** @var OrderItemDetail $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_ORDER_ITEM_DETAIL, new OrderItemDetail($item));
        foreach ($event->getRows() as $row) {
            $a['detail_row'] .= $row;
        }

        $a['adjustments'] = [];
        foreach ($this->adapter->getIterator('comOrderItemAdjustment', ['item' => $item->get('id')]) as $adjustment) {
            $a['adjustments'][] = $adjustment->toArray();
        }

        $a['taxes'] = [];

        /** @var \comOrderItemTax $tax */
        foreach ($this->adapter->getCollection('comOrderItemTax', ['item' => $item->get('id')]) as $tax) {
            $taxInfo = $tax->toArray();
            if ($rate = $this->adapter->getObject('comTaxRate', ['id' => $tax->get('tax_rate')])) {
                $taxInfo['rate'] = $rate->toArray();
            }
            $a['taxes'][] = $taxInfo;
        }


        $a['actions'] = [];

        if (in_array($this->order->getState(), [\comOrder::STATE_CART, \comOrder::STATE_PROCESSING], true)) {
            // Determine if item has a product relation. Add option to update product or edit order item.
            if ($item->get('product') > 0) {
                $editProductUrl = $this->adapter->makeAdminUrl('order/products/update', ['id' => $a['id'], 'order' => $a['order']]);
                $a['actions'][] = (new Action())
                    ->setUrl($editProductUrl)
                    ->setTitle($this->adapter->lexicon('commerce.product.update'))
                    ->setIcon('icon-edit');
            }
            $editUrl = $this->adapter->makeAdminUrl('order/items/update', ['id' => $a['id'], 'order' => $a['order']]);
            $a['actions'][] = (new Action())
                ->setUrl($editUrl)
                ->setTitle($this->adapter->lexicon('commerce.orderitem.edit'))
                ->setIcon('icon-edit');

            $deleteUrl = $this->adapter->makeAdminUrl('order/items/delete', ['id' => $a['id'], 'order' => $a['order']]);
            $a['actions'][] = (new Action())
                ->setUrl($deleteUrl)
                ->setTitle($this->adapter->lexicon('commerce.orderitem.delete'))
                ->setIcon('icon-trash');
        }

        return $a;
    }

    private function getShipmentActions(\comOrderShipment $shipment)
    {
        // Fetch actions on the shipment
        $actions = [];

        if (in_array($this->order->getState(), [\comOrder::STATE_CART, \comOrder::STATE_PROCESSING], true)) {
            $editUrl = $this->adapter->makeAdminUrl('order/shipments/update', ['id' => $shipment->get('id'), 'order' => $shipment->get('order')]);
            $actions[] = (new Action())
                ->setUrl($editUrl)
                ->setTitle($this->adapter->lexicon('commerce.shipment.edit'))
                ->setIcon('icon-edit');

            if (0 === $this->adapter->getCount('comOrderItem', ['shipment' => $shipment->get('id')])) {
                $deleteUrl = $this->adapter->makeAdminUrl('order/shipments/delete', ['id' => $shipment->get('id'), 'order' => $shipment->get('order')]);
                $actions[] = (new Action())
                    ->setUrl($deleteUrl)
                    ->setTitle($this->adapter->lexicon('commerce.shipment.delete'))
                    ->setIcon('icon-trash');
            }
        }

        $actions = array_merge($actions, $shipment->getShipmentActions());
        /** @var ShipmentActions $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_ORDERSHIPMENT_ACTIONS, new ShipmentActions($actions, $shipment));
        return $event->getActions();
    }
}
