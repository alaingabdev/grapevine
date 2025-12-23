<?php

namespace modmore\Commerce\Admin\Configuration\PaymentMethods;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\AvailabilityRenderer;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'payment-methods';
    public $title = '';
    public $defaultSort = 'sortorder';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comPaymentMethod');
        $c->where([
            'removed' => false,
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comPaymentMethod', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comPaymentMethod[] $collection */
        $collection = $this->adapter->getCollection('comPaymentMethod', $c);

        foreach ($collection as $paymentMethod) {
            $items[] = $this->prepareItem($paymentMethod);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('gateway', $this->adapter->lexicon('commerce.gateway'), true),
            new Column('enabled_in', $this->adapter->lexicon('commerce.enabled_in')),
            new Column('price', $this->adapter->lexicon('commerce.price'), true),
            new Column('orders_between', $this->adapter->lexicon('commerce.orders_between')),
            new Column('sortorder', $this->adapter->lexicon('commerce.sortorder'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-method',
            'title' => $this->adapter->lexicon('commerce.add_payment_method'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/payment_methods/create'),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'payment',
            'modal_title' => $this->adapter->lexicon('commerce.new_payment_method'),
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

    public function prepareItem(\comPaymentMethod $paymentMethod)
    {
        $item = $paymentMethod->toArray();
        $price = [];
        if ($item['price'] !== 0) {
            $price[] = $item['price_formatted'];
        }
        if ($item['price_percentage'] !== 0.0) {
            $price[] = $item['price_percentage_formatted'];
        }
        $item['price'] = implode(' + ', $price);

        $enabledIn = [];
        if ($item['enabled_in_test']) {
            $enabledIn[] = $this->adapter->lexicon('commerce.test');
        }
        if ($item['enabled_in_live']) {
            $enabledIn[] = $this->adapter->lexicon('commerce.live');
        }
        $enabledIn = implode(', ', $enabledIn);
        $item['enabled_in'] = $enabledIn;

        $item['orders_between'] = (new AvailabilityRenderer($this->commerce))
            ->renderOrderOptions(
                $item['minimum_order_total'],
                $item['maximum_order_total'],
                $item['minimum_order_items'],
                $item['maximum_order_items'],
                $item['allowed_contexts']
            );

        $updateUrl = $this->adapter->makeAdminUrl('configuration/payment_methods/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $this->encode($item['name']) . '</a>';
        $item['name'] .= ' <nobr style="color: #6a6a6a;">(#' . $item['id'] . ')</nobr>';

        // Simplify display of the gateway, class names can get quite long
        $item['gateway'] = str_replace([
            'modmore\Commerce\Gateways\\',
            'modmore\Commerce\\',
            'Gateways\\',
        ], '', $item['gateway']);

        // Define the actions for the item
        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setUrl($updateUrl)
            ->setTitle($this->adapter->lexicon('commerce.edit_payment_method'))
            ->setModalTitle($this->adapter->lexicon('commerce.edit_payment_method') . ': ' . htmlentities($paymentMethod->get('name'), ENT_QUOTES, 'UTF-8'))
            ->setIcon('icon-edit');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/payment_methods/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.delete_payment_method'))
            ->setIcon('icon-trash');

        return $item;
    }
}
