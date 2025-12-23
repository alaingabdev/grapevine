<?php

namespace modmore\Commerce\Admin\Modules\Discounts;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\AvailabilityRenderer;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    protected $classKey = '';
    protected $classKeyAction = '';
    public $key = 'discounts';
    public $title = '';
    public $defaultSort = 'last_used';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery($this->classKey);
        $c->where([
            'removed' => false,
            'class_key' => $this->classKey,
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount($this->classKey, $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comDiscount[] $collection */
        $collection = $this->adapter->getCollection($this->classKey, $c);

        foreach ($collection as $object) {
            $items[] = $this->prepareItem($object);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('target', $this->adapter->lexicon('commerce.discount_target.' . $this->classKey), true, true),
            new Column('active', $this->adapter->lexicon('commerce.enabled'), true),
            new Column('discount', $this->adapter->lexicon('commerce.discount'), true),
            new Column('orders_between', $this->adapter->lexicon('commerce.orders_between')),
            new Column('available_from', $this->adapter->lexicon('commerce.available_from'), true),
            new Column('available_until', $this->adapter->lexicon('commerce.available_until'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-discount',
            'title' => $this->adapter->lexicon('commerce.add_discount.' . $this->classKey),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/create'),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'icon-plus',
            'modal_title' => $this->adapter->lexicon('commerce.add_discount.' . $this->classKey),
            'position' => 'top',
        ];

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

    public function prepareItem(\comDiscount $discount)
    {
        $item = $discount->toArray();
        $formattedDiscount = [];
//        if ($item['discount'] !== 0) {
//            $formattedDiscount[] = $item['discount_formatted'];
//        }
        if ($item['discount_percentage'] !== 0.0) {
            $formattedDiscount[] = $item['discount_percentage_formatted'];
        }
        $item['discount'] = implode(' + ', $formattedDiscount);

//        $used = $this->adapter->getCount('comCouponUsage', ['coupon' => $item['id']]);
//        $usedString = $used . '/' . $item['max_uses'];
//        switch (true) {
//            case $used === $item['max_uses']:
//                $usedString = '<span style="color:red;">' . $usedString . '</span>';
//                break;
//            case $used >= ($item['max_uses'] / 2):
//                $usedString = '<span style="color:orange;">' . $usedString . '</span>';
//                break;
//            default:
//                $usedString = '<span style="color: green;">' . $usedString . '</span>';
//                break;
//        }
//        $item['usage'] .= $usedString;

        $item['active'] = $item['active'] ? $this->adapter->lexicon('commerce.active') : $this->adapter->lexicon('commerce.inactive');
        $item['available_from'] = $item['available_from_formatted'];
        $item['available_until'] = $item['available_until_formatted'];

        $item['orders_between'] = $this->getOrdersBetween($item);

        $item['time_between'] = ($item['available_from'] > 0) ? 'From ' . $item['available_from_formatted'] : '';
        if ($item['available_until']) {
            $item['time_between'] .= ((empty($item['time_between'])) ? 'Until ' : ' until ') . $item['available_until_formatted'];
        }

        // Define the actions for the item
        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/update', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.update_discount'))
            ->setModalTitle($this->adapter->lexicon('commerce.update_discount'))
            ->setIcon('icon-edit');
//
//        $item['actions'][] = (new Action())
//            ->setUrl($this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/usage', ['coupon' => $item['id']]))
//            ->setTitle($this->adapter->lexicon('commerce.discount_usage'))
//            ->setIcon('icon-tags');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.delete_discount'))
            ->setIcon('icon-trash');

        return $item;
    }

    /**
     * @param $item
     * @return mixed
     */
    protected function getOrdersBetween($item)
    {
        $between = (new AvailabilityRenderer($this->commerce))
            ->renderOrderOptions(
                $item['minimum_order_total'],
                $item['maximum_order_total'],
                $item['minimum_order_items'],
                $item['maximum_order_items']
            );

        if (!empty($item['products'])) {
            $between .= ', ' . $this->adapter->lexicon('commerce.on_specific_products');
        }

        return $between;
    }
}
