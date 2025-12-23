<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Dispatcher\Event;

/**
 * The TopNavMenu event is fired when generating the top navigation in the merchant dashboard.
 *
 * @package modmore\Commerce\Events
 */
class TopNavMenu extends Event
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
