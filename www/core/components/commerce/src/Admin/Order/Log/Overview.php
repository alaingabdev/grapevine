<?php

namespace modmore\Commerce\Admin\Order\Log;

use modmore\Commerce\Admin\Order\OrderTitle;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Overview extends \modmore\Commerce\Admin\Order\Overview
{
    public $key = 'order/log';
    public $title = 'commerce.order.log_title';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_log'];

    public function setUp()
    {
        $this->addSection((new OrderTitle($this->commerce, ['order' => $this->order]))->setUp());
        $section = new SimpleSection($this->commerce);
        $section->addWidget((new Grid($this->commerce, ['order' => $this->order->get('id')]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
