<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Generator;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Events\Admin\OrderMenu;
use modmore\Commerce\Exceptions\NotFoundException;

class Overview extends Page
{
    public const COLLECT_MENU_EVENT = 'product.collect_menu';

    public $priority = 0;
    public $key = 'product';
    public $title = 'commerce.product_title';
    public static $permissions = ['commerce', 'commerce_products'];

    /** @var \comProduct */
    protected $product;

    public function __construct(\Commerce $commerce, array $options, Generator $generator)
    {
        parent::__construct($commerce, $options, $generator);

        $id = array_key_exists('product', $options) && is_numeric($options['product']) ? (int)$options['product'] : 0;

        $this->product = $this->adapter->getObject('comProduct', ['id' => $id, 'removed' => false]);
        if (!($this->product instanceof \comProduct)) {
            throw new NotFoundException($this->adapter->lexicon('commerce.product_not_found', ['id' => $id]));
        }
    }

    public function getTitle()
    {
        return $this->adapter->lexicon($this->title, ['sku' => $this->product->get('sku')]);
    }

    public function setUp()
    {
        $this->addSection((new ProductHeader($this->commerce, ['product' => $this->product]))->setUp());

        $section = new SimpleSection($this->commerce);
        $section->addWidget(new ItemGrid($this->commerce, ['product' => $this->product->get('id')]));
        $this->addSection($section);
        return $this;
    }

    public function getSubmenu(array $menu)
    {
        $items = [];

        $items[] = [
            'name' => $this->adapter->lexicon('commerce.product.overview'),
            'key' => 'product',
            'icon' => 'icon icon-shopping-basket',
            'link' => $this->adapter->makeAdminUrl('product', ['product' => $this->product->get('id')]),
        ];

        // Fire an event so people can hook into the way this menu is built before it happens
        $event = new OrderMenu($items, $this);
        $this->commerce->dispatcher->dispatch(self::COLLECT_MENU_EVENT, $event);
        $items = $event->getItems();

        return $items;
    }

    public function getTopMenuActiveKey()
    {
        return 'products';
    }
}
