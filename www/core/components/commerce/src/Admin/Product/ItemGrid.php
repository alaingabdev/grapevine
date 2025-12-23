<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Widgets\GridWidget;

class ItemGrid extends GridWidget
{
    public $key = 'product-items';
    public $title = 'commerce.product.order_items';
    public $defaultSort = 'order_created_on';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = array())
    {
        $productId = $this->getOption('product');

        $items = [];

        $c = $this->adapter->newQuery('comOrderItem');
        $c->select($this->adapter->getSelectColumns('comOrderItem', 'comOrderItem'));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'created_on', 'test', 'status']));
        $c->leftJoin('comOrder', 'Order');
        $c->where([
            'product' => $productId,
            'Order.test' => $this->commerce->isTestMode(),
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comOrderItem', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comOrderItem[] $collection */
        $collection = $this->adapter->getCollection('comOrderItem', $c);

        foreach ($collection as $object) {
            $items[] = $this->prepareItem($object);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            [
                'name' => 'order',
                'title' => $this->adapter->lexicon('commerce.order'),
                'sortable' => true,
                'raw' => true,
            ],
            [
                'name' => 'order_created_on',
                'title' => $this->adapter->lexicon('commerce.created_on'),
                'sortable' => true,
            ],
            [
                'name' => 'quantity',
                'title' => $this->adapter->lexicon('commerce.quantity'),
                'sortable' => true,
            ],
            [
                'name' => 'price',
                'title' => $this->adapter->lexicon('commerce.price'),
                'sortable' => true,
            ],
            [
                'name' => 'subtotal',
                'title' => $this->adapter->lexicon('commerce.subtotal'),
                'sortable' => true,
            ],
            [
                'name' => 'discount',
                'title' => $this->adapter->lexicon('commerce.discount'),
                'sortable' => true,
            ],
            [
                'name' => 'tax',
                'title' => $this->adapter->lexicon('commerce.tax'),
                'sortable' => true,
            ],
            [
                'name' => 'total',
                'title' => $this->adapter->lexicon('commerce.total'),
                'sortable' => true,
            ],
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => ((int)$options['limit'] === 10) ? '' : (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'four wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comOrderItem $orderItem)
    {
        $item = $orderItem->toArray();

        $order = $orderItem->getOrder();
        if ($order) {
            $refOrId = $order->get('reference') ?: '#' . $order->get('id');
            $viewOrderLink = $this->adapter->makeAdminUrl('order', ['order' => $item['order']]);
            $item['order'] = '<a href="' . $viewOrderLink . '" class="commerce-ajax-modal">' . $refOrId . '</a>';
            $item['order']  .= $order->getStatusTag();
        } else {
            $item['order'] = '<del>#' . $item['order'] . '</del>';
        }

        $item['order_created_on'] = $orderItem->formatValue($item['order_created_on'], 'date');
        $item['price'] = $item['price_formatted'];
        $item['subtotal'] = $item['subtotal_formatted'];
        $item['discount'] = $item['discount_formatted'];
        $item['tax'] = $item['tax_formatted'];
        $item['total'] = $item['total_formatted'];

        return $item;
    }
}
