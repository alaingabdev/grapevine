<?php

namespace modmore\Commerce\Admin\Orders;

use comCartOrder;
use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;
use modmore\Commerce\Events\Admin\OrderActions;

class Grid extends GridWidget
{
    public $key = 'order-table';
    public $title = '';
    protected $_filteredAddress;
    public $defaultSort = 'received_on';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = [])
    {
        $items = [];

        $state = $this->getOption('state');
        $stateClasses = [];
        switch ($state) {
            case \comOrder::STATE_CART:
                $stateClasses[] = 'comCartOrder';
                $desc = $this->adapter->getDescendants('comCartOrder');
                if (count($desc) > 0) {
                    $stateClasses = array_merge($stateClasses, $desc);
                }
                break;
            case \comOrder::STATE_PROCESSING:
                $stateClasses[] = 'comProcessingOrder';
                $desc = $this->adapter->getDescendants('comProcessingOrder');
                if (count($desc) > 0) {
                    $stateClasses = array_merge($stateClasses, $desc);
                }
                break;
            case \comOrder::STATE_COMPLETED:
                $stateClasses[] = 'comCompletedOrder';
                $desc = $this->adapter->getDescendants('comCompletedOrder');
                if (count($desc) > 0) {
                    $stateClasses = array_merge($stateClasses, $desc);
                }
                break;
            case \comOrder::STATE_CANCELLED:
                $stateClasses[] = 'comCancelledOrder';
                $desc = $this->adapter->getDescendants('comCancelledOrder');
                if (count($desc) > 0) {
                    $stateClasses = array_merge($stateClasses, $desc);
                }
                break;
            case \comOrder::STATE_UNKNOWN:
                $stateClasses[] = 'comOrder';
                break;
        }
        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'class_key:IN' => $stateClasses,
            'test' => $this->commerce->isTestMode(),
        ]);

        // Find an exact or fuzzy match by the ID
        if (array_key_exists('search_by_id', $options) && $options['search_by_id'] > 0) {
            $c->where([
                'id' => (int)$options['search_by_id'],
                'OR:id:LIKE' => '%' . $options['search_by_id'] . '%',
                'OR:reference:LIKE' => '%' . $options['search_by_id'] . '%',
            ]);
        }

        if (array_key_exists('search_by_address', $options) && strlen($options['search_by_address']) > 0) {
            $this->_filteredAddress = $addressSearch = $options['search_by_address'];

            $c->leftJoin('comOrderAddress', 'Address', 'comOrder.id = Address.order');
            $c->where([
                'Address.fullname:LIKE' => "%{$addressSearch}%",
                'OR:Address.firstname:LIKE' => "%{$addressSearch}%",
                'OR:Address.lastname:LIKE' => "%{$addressSearch}%",
                'OR:Address.company:LIKE' => "%{$addressSearch}%",
                'OR:Address.address1:LIKE' => "%{$addressSearch}%",
                'OR:Address.address2:LIKE' => "%{$addressSearch}%",
                'OR:Address.address3:LIKE' => "%{$addressSearch}%",
                'OR:Address.zip:LIKE' => "%{$addressSearch}%",
                'OR:Address.city:LIKE' => "%{$addressSearch}%",
                'OR:Address.state:LIKE' => "%{$addressSearch}%",
            ]);
        }

        // Filter on the status
        if (array_key_exists('status', $options) && $options['status'] > 0) {
            $c->where([
                'status' => (int)$options['status']
            ]);
        }

        // Filter on the context
        if (array_key_exists('context', $options) && $options['context'] !== '') {
            $c->where([
                'context' => (string)$options['context']
            ]);
        }

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);
        if ($sortby === 'received_on') {
            $c->sortby('created_on', $sortdir);
        }

        $count = $this->adapter->getCount('comOrder', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comOrder[] $collection */
        $collection = $this->adapter->getCollection('comOrder', $c);

        foreach ($collection as $order) {
            $items[] = $this->prepareItem($order);
        }

        return $items;
    }

    public function getColumns(array $options = [])
    {
        return [
            new Column('id', $this->adapter->lexicon('commerce.order_id'), true),
            new Column('reference', $this->adapter->lexicon('commerce.reference'), true),
            new Column('received_on', $this->adapter->lexicon('commerce.received_on'), true),
            new Column('total', $this->adapter->lexicon('commerce.total'), true),
            new Column('total_due', $this->adapter->lexicon('commerce.total_due'), true),
        ];
    }

    public function getTopToolbar(array $options = [])
    {
        $toolbar = [];

        if ($this->adapter->hasPermission('commerce_order_manual_create')) {
            $toolbar[] = [
                'name' => 'create-order',
                'title' => $this->adapter->lexicon('commerce.order.create'),
                'type' => 'button',
                'link' => $this->adapter->makeAdminUrl('order/create', ['class_key' => comCartOrder::class]),
                'button_class' => 'commerce-ajax-modal',
                'icon_class' => 'plus',
                'modal_title' => $this->adapter->lexicon('commerce.order.create'),
                'position' => 'top',
            ];
        }

        $toolbar[] = [
            'name' => 'search_by_id',
            'title' => $this->adapter->lexicon('commerce.search_by_id'),
            'type' => 'textfield',
            'value' => array_key_exists('search_by_id', $options) ? (int)$options['search_by_id'] : '',
            'position' => 'top',
            'width' => 'two wide',
        ];

        $toolbar[] = [
            'name' => 'search_by_address',
            'title' => $this->adapter->lexicon('commerce.search_by_address'),
            'type' => 'textfield',
            'value' => array_key_exists('search_by_address', $options) ? htmlentities($options['search_by_address'], ENT_QUOTES, 'UTF-8') : '',
            'position' => 'top',
            'width' => 'four wide',
        ];

        $contexts = $this->_getContextOptions();
        if (count($contexts) > 1) {
            $toolbar[] = [
                'name' => 'context',
                'title' => $this->adapter->lexicon('commerce.context'),
                'type' => 'select',
                'value' => array_key_exists('context', $options) ? $options['context'] : '',
                'options' => $contexts,
                'position' => 'top',
                'width' => 'three wide',
            ];
        }

        $toolbar[] = [
            'name' => 'status',
            'title' => $this->adapter->lexicon('commerce.status'),
            'type' => 'select',
            'value' => array_key_exists('status', $options) ? (int)$options['status'] : '',
            'options' => $this->_getStatusOptions(),
            'position' => 'top',
            'width' => 'three wide',
        ];

        $toolbar[] = [
            'name' => 'batch-actions',
            'title' => $this->adapter->lexicon('commerce.batch_action.change_status'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('orders/batch/status_change'),
            'button_class' => 'commerce-ajax-modal batch-action ui right floated button',
            'icon_class' => 'tags',
            'modal_title' => $this->adapter->lexicon('commerce.new_status'),
            'position' => 'top',
            'width' => count($contexts) > 1 ? 'three wide' : 'six wide'
        ];

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => ((int)$options['limit'] === 10) ? '' : (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'two wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comOrder $order)
    {
        $item = $order->toArray();

        $itemId = $order->get('id');
        $detailUrl = $this->adapter->makeAdminUrl('order', ['order' => $itemId]);
        $item['detail_url'] = $detailUrl;

        $address = $order->getShippingAddress();
        if ($address) {
            $item['shipping_address'] = $address->toArray();
        }

        $status = $order->getStatus();
        $item['status'] = $status->toArray();
        $item['status_light_color'] = $status->isLightColor();

        $item['shipments'] = [];
        /** @var \comOrderShipment[] $shipments */
        $shipments = $this->adapter->getCollection('comOrderShipment', ['order' => $order->get('id')]);

        $item['shipping_method'] = [];
        foreach ($shipments as $shipment) {
            $method = $shipment->getShippingMethod(false);
            $item['shipping_method'][] = $method ? $method->get('name') : '#' . $shipment->get('method');
            $sa = $shipment->toArray();
            $sa['method'] = $method ? $method->toArray() : false;
            $item['shipments'][] = $sa;
        }
        $shippingMethod = $order->getShippingMethod();
        if ($shippingMethod) {
            $item['shipping_method'][] = $shippingMethod->get('name');
        }
        $item['shipping_method'] = implode(', ', $item['shipping_method']);


        $item['payment_method'] = [];
        $transactions = $order->getTransactions();
        if (count($transactions) !== 0) {
            $transaction = reset($transactions);
            $paymentMethod = $transaction->getMethod();
            $item['payment_method'][] = $paymentMethod ? $paymentMethod->get('name') : '#' . $transaction->get('method');
        }
        $item['payment_method'] = implode(', ', $item['payment_method']);


        $item['items'] = [];

        foreach ($order->getItems() as $orderItem) {
            $oia = $orderItem->toArray();
            if ($product = $orderItem->getProduct()) {
                $oia['product'] = $product->toArray();
            }
            $item['items'][] = $oia;
        }

        $actions = [];

        if ($this->adapter->hasPermission('commerce_order')) {
            $actions[] = (new Action())
                ->setUrl($detailUrl)
                ->setIcon('zoom')
                ->setModalTitle($this->adapter->lexicon('commerce.order.quick_view_details'));

            $actions[] = (new Action())
                ->setUrl($detailUrl)
                ->setTitle($this->adapter->lexicon('commerce.order.view_details'))
                ->setModal(false);
        }

        if ($this->adapter->hasPermission('commerce_order_messages_send')) {
            $defaultMsgType = $this->adapter->getOption('commerce.default_message_type', null, 'comOrderEmailMessage', true);
            $actions[] = (new Action())
                ->setUrl($this->adapter->makeAdminUrl('order/messages/create', ['order' => $order->get('id'), 'class_key' => $defaultMsgType]))
                ->setTitle($this->adapter->lexicon('commerce.create_message'));
        }

        $item['status_changes'] = [];
        if ($this->adapter->hasPermission('commerce_order_change_status')) {
            $status = $order->getStatus();
            if ($status) {
                $changes = $status->getAvailableChanges();

                foreach ($changes as $change) {
                    $changeUrl = $this->adapter->makeAdminUrl('order/set_status', ['order' => $order->get('id'), 'id' => $change->get('id')]);
                    $item['status_changes'][] = (new Action())
                        ->setUrl($changeUrl)
                        ->setTitle($change->get('name'));
                }
            }
        }

        /** @var OrderActions $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_ORDER_ACTIONS, new OrderActions($actions, $order));
        $actions = $event->getActions();

        $item['actions'] = $actions;

        return $item;
    }

    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _getStatusOptions()
    {
        $return = [];

        // Grab the configured statuses for the current state
        $c = $this->adapter->newQuery('comStatus');
        $c->where(['state' => $this->getOption('state')]);
        $c->sortby('sortorder', 'ASC');
        $c->sortby('name', 'ASC');
        $c->limit(0);

        /** @var \comStatus[] $statuses */
        $statuses = $this->adapter->getCollection('comStatus', $c);

        foreach ($statuses as $status) {
            $return[] = [
                'value' => $status->get('id'),
                'label' => $status->get('name')
            ];
        }

        return $return;
    }

    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _getContextOptions()
    {
        $return = [];

      // Grab the configured statuses for the current state
        $c = $this->adapter->newQuery('comOrder');
        $c->select($this->adapter->getSelectColumns('comOrder', 'comOrder', '', ['context']));
        $c->groupby('context');
        $c->limit(0);

      /** @var \comOrder $order */
        foreach ($this->adapter->getIterator('comOrder', $c) as $order) {
            $return[] = [
            'value' => $order->get('context'),
            'label' => $order->get('context')
            ];
        }

        return $return;
    }

    public function getNoResults()
    {
        return $this->adapter->lexicon('commerce.grid.no_results.orders');
    }


    public function render(array $phs)
    {
        return $this->commerce->view()->render('admin/orders/grid.twig', $phs);
    }
}
