<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Order\Overview;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Create extends Overview
{
    public $key = 'order/message/create';
    public $title = 'commerce.create_message';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_messages', 'commerce_order_messages_send'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, ['id' => 0, 'order' => $this->order->get('id')]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
