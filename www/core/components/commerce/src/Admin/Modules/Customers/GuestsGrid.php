<?php

namespace modmore\Commerce\Admin\Modules\Customers;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class GuestsGrid extends GridWidget
{
    public $key = 'guest-customers';
    public $title = '';
    public $defaultSort = 'fullname';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comOrderAddress');
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'comOrderAddress'));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['user', 'total', 'test']));
        $c->innerJoin('comOrder', 'Order');
        $c->where([
            'Order.user' => 0,
            'Order.test' => $this->commerce->isTestMode(),
            'AND:Order.class_key:!=' => 'comCartOrder',
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);
        if ($sortby === 'fullname') {
            $c->sortby('firstname', $sortdir);
        }

        $count = $this->adapter->getCount('comAddress', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comOrderAddress[] $collection */
        $collection = $this->adapter->getCollection('comOrderAddress', $c);

        foreach ($collection as $object) {
            $items[] = $this->prepareItem($object);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('fullname', $this->adapter->lexicon('commerce.name'), true),
            new Column('email', $this->adapter->lexicon('commerce.address.email'), true),
            new Column('address', $this->adapter->lexicon('commerce.address'), true, true),
            new Column('order_count', $this->adapter->lexicon('commerce.module.customers.order_count')),
            new Column('order_total', $this->adapter->lexicon('commerce.module.customers.order_total')),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

//        $toolbar[] = [
//            'name' => 'add-coupon',
//            'title' => $this->adapter->lexicon('commerce.add_coupon'),
//            'type' => 'button',
//            'link' => $this->adapter->makeAdminUrl('coupons/create'),
//            'button_class' => 'commerce-ajax-modal',
//            'icon_class' => 'icon-plus',
//            'modal_title' => $this->adapter->lexicon('commerce.add_coupon'),
//            'position' => 'top',
//        ];

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'four wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comOrderAddress $address)
    {
        $item = $address->toArray('', false, true);
        $item['order_count'] = 1; // guests by definition only ever have one order
        $item['order_total'] = $this->commerce->formatValue($item['order_total'], 'financial');

        // @todo add something to browse orders or perhaps update addresses

        if (empty($item['fullname'])) {
            $item['fullname'] = $item['firstname'] . ' ' . $item['lastname'];
        }

        $item['address'] = $this->commerce->formatAddress($address->toArray());

        return $item;
    }
}
