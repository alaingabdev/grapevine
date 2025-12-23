<?php

namespace modmore\Commerce\Admin\Modules\Coupons\Usage;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'coupons';
    public $title = '';
    public $defaultSort = 'used_on';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comCouponUsage');
        $c->leftJoin('comCoupon', 'Coupon');
        $c->leftJoin('modUser', 'User');
        $c->select($this->adapter->getSelectColumns('comCouponUsage', 'comCouponUsage'));
        $c->select($this->adapter->getSelectColumns('comCoupon', 'Coupon', 'coupon_'));
        $c->select($this->adapter->getSelectColumns('modUser', 'User', 'user_', array('id', 'username')));

        // Options provided by the section/page
        if ($coupon = (int)$this->getOption('coupon')) {
            $c->where(['coupon' => $coupon]);
        }
        if ($user = (int)$this->getOption('user')) {
            $c->where(['user' => $user]);
        }
        if ($order = (int)$this->getOption('order')) {
            $c->where(['order' => $order]);
        }
        // Options provided from a REQUEST
        if (array_key_exists('coupon', $options)) {
            $c->where(['coupon' => $options['coupon']]);
        }

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comCouponUsage', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comCouponUsage[] $collection */
        $collection = $this->adapter->getCollection('comCouponUsage', $c);

        foreach ($collection as $object) {
            $items[] = $this->prepareItem($object);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('coupon_code', $this->adapter->lexicon('commerce.coupon'), true),
            new Column('used_on', $this->adapter->lexicon('commerce.used_on'), true),
            new Column('discount', $this->adapter->lexicon('commerce.discount'), true),
            new Column('order', $this->adapter->lexicon('commerce.order'), true, true),
            new Column('user_username', $this->adapter->lexicon('commerce.user')),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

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

    public function prepareItem(\comCouponUsage $usage)
    {
        $item = $usage->toArray('', false, true);

        if ($item['order'] > 0 && $order = $this->adapter->getObject('comOrder', ['id' => $item['order'], 'test' => $this->commerce->isTestMode()])) {
            $orderUrl = $this->adapter->makeAdminUrl('order', ['order' => $item['order']]);
            $item['order'] = '<a href="' . $orderUrl . '" class="commerce-ajax-modal">#' . $order->get('reference') . '</a>';
        } else {
            $item['order'] = '<strike>#' . $item['order'] . '</strike>';
        }

        $item['used_on'] = $item['used_on_formatted'];
        $item['discount'] = $item['discount_formatted'];

        return $item;
    }
}
