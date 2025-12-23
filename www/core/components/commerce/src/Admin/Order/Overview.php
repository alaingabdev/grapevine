<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Generator;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Events\Admin\OrderMenu;
use modmore\Commerce\Exceptions\NotFoundException;

class Overview extends Page
{
    public const COLLECT_MENU_EVENT = 'order.collect_menu';

    public $priority = 0;
    public $key = 'order';
    public $title = 'commerce.order_header';
    public static $permissions = ['commerce', 'commerce_order'];

    /** @var \comOrder */
    protected $order;

    public function __construct(\Commerce $commerce, array $options, Generator $generator)
    {
        parent::__construct($commerce, $options, $generator);

        $id = array_key_exists('order', $options) && is_numeric($options['order']) ? (int)$options['order'] : 0;

        $this->order = $this->adapter->getObject('comOrder', [
            'id' => $id,
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!($this->order instanceof \comOrder)) {
            throw new NotFoundException($this->adapter->lexicon('commerce.order_not_found', ['id' => $id]));
        }

        $this->commerce->setWorkingContext($this->order->get('context'));
    }

    public function getTitle()
    {
        if ($this->order->get('reference')) {
            $this->title = 'commerce.order_header_ref';
        }
        return $this->adapter->lexicon($this->title, ['id' => $this->order->get('id'), 'reference' => $this->order->get('reference')]);
    }

    public function setUp()
    {
        $this->addSection((new OrderTitle($this->commerce, ['order' => $this->order]))->setUp());
        $this->addSection((new OrderDetails($this->commerce, ['order' => $this->order]))->setUp());
        $this->addSection((new ItemSection($this->commerce, ['order' => $this->order]))->setUp());
//        $this->addSection((new CustomerSection($this->commerce, ['order' => $this->order]))->setUp());
//        $this->addSection((new ShipmentSection($this->commerce, ['order' => $this->order]))->setUp());
        if ($this->adapter->hasPermission('commerce_order_transactions')) {
            $this->addSection((new TransactionSection($this->commerce, ['order' => $this->order]))->setUp());
        }
        return $this;
    }

    public function getSubmenu(array $menu)
    {
        $items = [];

        $items[] = [
            'name' => $this->adapter->lexicon('commerce.order.overview'),
            'key' => 'order',
            'icon' => 'icon icon-shopping-basket',
            'link' => $this->adapter->makeAdminUrl('order', ['order' => $this->order->get('id')]),
        ];

        $items[] = [
            'name' => $this->adapter->lexicon('commerce.order.messages'),
            'key' => 'order/messages',
            'icon' => 'icon icon-envelope',
            'link' => $this->adapter->makeAdminUrl('order/messages', ['order' => $this->order->get('id')]),
        ];

        $items[] = [
            'name' => $this->adapter->lexicon('commerce.order.log'),
            'key' => 'order/log',
            'icon' => 'icon icon-list',
            'link' => $this->adapter->makeAdminUrl('order/log', ['order' => $this->order->get('id')]),
        ];

        // Fire an event so people can hook into the way this menu is built before it happens
        $event = new OrderMenu($items, $this);
        $this->commerce->dispatcher->dispatch(self::COLLECT_MENU_EVENT, $event);
        $items = $event->getItems();

        return $items;
    }

    public function getTopMenuActiveKey()
    {
        return 'orders';
    }
}
