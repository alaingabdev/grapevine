<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'delivery-types';
    public $title = '';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comDeliveryType');
        $c->where([
            'removed' => false,
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comDeliveryType', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comDeliveryType[] $collection */
        $collection = $this->adapter->getCollection('comDeliveryType', $c);

        foreach ($collection as $deliveryType) {
            $items[] = $this->prepareItem($deliveryType);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('shipment_type', $this->adapter->lexicon('commerce.shipment_type')),
            new Column('shipping_step', $this->adapter->lexicon('commerce.delivery_type.shipping_step')),
            new Column('description', $this->adapter->lexicon('commerce.description'), true),
            new Column('usage', $this->adapter->lexicon('commerce.used_for')),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $addButton = [
            'name' => 'add-delivery-type',
            'title' => $this->adapter->lexicon('commerce.delivery_types.add'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/delivery_types/create'),
            'button_class' => 'commerce-ajax-modal',
            'modal_title' => $this->adapter->lexicon('commerce.delivery_types.add'),
            'icon_class' => 'plus',
            'position' => 'top',
        ];

        $descendants = $this->adapter->getDescendants('comDeliveryType');
        if (count($descendants) > 0) {
            $addButton['menu'] = [];

            $addButton['menu'][] = [
                'url' => $this->adapter->makeAdminUrl('configuration/delivery_types/create', ['class_key' => 'comDeliveryType']),
                'title' => $this->adapter->lexicon('commerce.add_comDeliveryType'),
                'modal' => true,
            ];

            foreach ($descendants as $descClass) {
                $addButton['menu'][] = [
                    'url' => $this->adapter->makeAdminUrl('configuration/delivery_types/create', ['class_key' => $descClass]),
                    'title' => $this->adapter->lexicon('commerce.add_' . $descClass),
                    'modal' => true,
                ];
            }
        }

        $toolbar[] = $addButton;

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

    public function prepareItem(\comDeliveryType $deliveryType)
    {
        $item = $deliveryType->toArray();

        $updateUrl = $this->adapter->makeAdminUrl('configuration/delivery_types/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $this->encode($item['name']) . '</a>';
        $item['name'] .= ' <nobr style="color: #6a6a6a;">(#' . $item['id'] . ')</nobr>';
        $item['shipment_type'] = $this->adapter->lexicon('commerce.' . $item['shipment_type']);
        $item['shipping_step'] = $this->adapter->lexicon('commerce.delivery_type.shipping_step.' . $item['shipping_step']);

        // Fill the usage column
        $isDefault = false;
        if ((int)$this->adapter->getOption('commerce.default_delivery_type') === $item['id']) {
            $isDefault = true;
            $item['usage'][] = $this->adapter->lexicon('commerce.system_default');
        }

        $c = $this->adapter->newQuery('modContextSetting');
        $c->where([
            'key' => 'commerce.default_delivery_type',
            'value' => $item['id']
        ]);
        foreach ($this->adapter->getIterator('modContextSetting', $c) as $cc) {
            $item['usage'][] = $cc->get('context_key');
        }

        $item['usage'][] = $this->adapter->getCount('comProduct', [
            'delivery_type' => $item['id'],
            'removed' => false
        ]) . ' ' . $this->adapter->lexicon('commerce.products');

        $item['usage'] = implode(', ', $item['usage']);

        // Define the actions for the item
        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setTitle($this->adapter->lexicon('commerce.delivery_types.edit'))
            ->setUrl($updateUrl)
            ->setModalTitle($this->adapter->lexicon('commerce.delivery_types.edit') . ': ' . htmlentities($deliveryType->get('name'), ENT_QUOTES, 'UTF-8'))
            ->setIcon('icon-edit');

        if (!$isDefault) {
            $item['actions'][] = (new Action())
                ->setTitle($this->adapter->lexicon('commerce.set_default_delivery_type'))
                ->setUrl($this->adapter->makeAdminUrl('configuration/delivery_types/set_default', ['delivery_type' => $item['id']]))
                ->setIcon('icon-link');
        }

        $item['actions'][] = (new Action())
            ->setTitle($this->adapter->lexicon('commerce.delivery_types.delete'))
            ->setUrl($this->adapter->makeAdminUrl('configuration/delivery_types/delete', ['id' => $item['id']]))
            ->setIcon('icon-trash');
        return $item;
    }
}
