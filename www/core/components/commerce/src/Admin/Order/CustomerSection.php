<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

class CustomerSection extends Section
{
    public $priority = 15;
    public $key = 'customer_section';
    public $title = '';

    public function setUp()
    {
        /** @var \comOrder $order */
        $order = $this->getOption('order');

        $addresses = [];
        $addressesCollection = $order->getOrderAddresses();
        foreach ($addressesCollection as $address) {
            $addresses[$address->get('type')] = $address->toArray();
        }
        $html = $this->commerce->view()->render('admin/orders/addresses.twig', ['addresses' => $addresses, 'order' => $order->toArray()]);

        $this->addWidget(new HtmlWidget($this->commerce, [
            'html' => $html,
        ]));
        return $this;
    }
}
