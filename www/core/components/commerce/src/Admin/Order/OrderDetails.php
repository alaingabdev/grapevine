<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Events\Admin\OrderActions;
use MODX\Revolution\modUser;

class OrderDetails extends Section
{
    public $priority = 8;
    public $key = 'order_details';
    public $title = 'commerce.order_header';

    /** @var \comOrder $order */
    protected $order;

    public function setUp()
    {
        $this->order = $this->getOption('order');

        $status = $this->order->getStatus();
        $phs = [
            'order' => $this->order->toArray(),
            'status' => $status->toArray(),
            'status_light_color' => $status->isLightColor(),
            'actions' => $this->getActions(),
            'order_fields' => $this->getOrderFields(),
            'status_changes' => [],
            'items' => [],
            'addresses' => [],
        ];

        foreach ($this->order->getItems(false) as $item) {
            $a = $item->toArray();
            if ($product = $item->getProduct()) {
                $a['product'] = $product->toArray();
            }
            $a['adjustments'] = [];
            foreach ($this->adapter->getIterator('comOrderItemAdjustment', ['item' => $item->get('id')]) as $adjustment) {
                $a['adjustments'][] = $adjustment->toArray();
            }
            $phs['items'][] = $a;
        }

        if ($this->adapter->hasPermission('commerce_order_change_status')) {
            $status = $this->order->getStatus();
            if ($status) {
                $changes = $status->getAvailableChanges();

                foreach ($changes as $change) {
                    $changeUrl = $this->adapter->makeAdminUrl('order/set_status', ['order' => $this->order->get('id'), 'id' => $change->get('id')]);
                    $phs['status_changes'][] = [
                        'url' => $changeUrl,
                        'title' => $change->get('name'),
                        'modal' => true,
                    ];
                }
            }
        }

        foreach ($this->order->getOrderAddresses(false) as $address) {
            $ta = $address->toArray();
            $phs['addresses'][$address->get('type')] = $ta;
        }

        if ($this->order->get('user') > 0) {
            $user = $this->adapter->getObject('modUser', ['id' => $this->order->get('user')]);
            if ($user instanceof \modUser || $user instanceof modUser) {
                $phs['user'] = $user->get(['id', 'username']);
            }
        }

        $this->addWidget(new HtmlWidget($this->commerce, [
            'html' => $this->commerce->view()->render('admin/orders/detail/details.twig', $phs),
        ]));

        return $this;
    }

    public function getTitle()
    {
        return '';
    }

    public function getActions()
    {
        $actions = [];

        if ($this->adapter->hasPermission('commerce_order_messages_send')) {
            $defaultMsgType = $this->adapter->getOption('commerce.default_message_type', null, 'comOrderEmailMessage', true);
            $actions[] = [
                'url' => $this->adapter->makeAdminUrl(
                    'order/messages/create',
                    ['order' => $this->order->get('id'), 'class_key' => $defaultMsgType]
                ),
                'title' => $this->adapter->lexicon('commerce.create_message'),
                'modal' => true
            ];
        }

        /** @var OrderActions $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_ORDER_ACTIONS, new OrderActions($actions, $this->order));
        $actions = $event->getActions();

        return $actions;
    }

    public function getOrderFields()
    {
        $fields = $this->order->getOrderFields();

        $rendered = [];
        foreach ($fields as $field) {
            $rendered[$field->getName()] = $field->renderForAdmin();
        }
        return $rendered;
    }
}
