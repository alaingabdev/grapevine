<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Order\OrderTitle;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Overview extends \modmore\Commerce\Admin\Order\Overview
{
    public $key = 'order/messages';
    public $title = 'commerce.order.messages_title';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_messages'];

    public function setUp()
    {
        $this->addSection((new OrderTitle($this->commerce, ['order' => $this->order]))->setUp());
        $section = new SimpleSection($this->commerce);
        $section->addWidget((new Grid($this->commerce, ['order' => $this->order->get('id')]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
