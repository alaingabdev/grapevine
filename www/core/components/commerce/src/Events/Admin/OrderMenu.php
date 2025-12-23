<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Dispatcher\Event;

/**
 * The OrderMenu event is used for the submenu on the order page.
 *
 * @package modmore\Commerce\Events
 */
class OrderMenu extends Event
{
    protected $items;
    protected $page;

    public function __construct(array $items, Page $page)
    {
        $this->items = $items;
        $this->page = $page;
    }

    public function getActivePage()
    {
        return $this->page;
    }

    public function getItems()
    {
        return $this->items;
    }

    public function setItems($items)
    {
        $this->items = $items;
    }
}
