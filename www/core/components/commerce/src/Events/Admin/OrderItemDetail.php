<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Dispatcher\Event;

/**
 * The OrderMenu event is used for the submenu on the order page.
 *
 * @package modmore\Commerce\Events
 */
class OrderItemDetail extends Event
{
    protected $item;
    protected $rows = [];

    public function __construct(\comOrderItem $item)
    {
        $this->item = $item;
    }

    public function getItem()
    {
        return $this->item;
    }

    public function addRow($html)
    {
        $this->rows[] = $html;
    }

    public function getRows()
    {
        return $this->rows;
    }
}
