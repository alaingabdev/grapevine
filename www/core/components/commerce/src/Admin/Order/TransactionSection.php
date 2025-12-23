<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Section;

class TransactionSection extends Section
{
    public $priority = 25;
    public $key = 'transactions_section';
    public $title = 'commerce.transactions';

    public function setUp()
    {
        /** @var \comOrder $order */
        $order = $this->getOption('order');

        $this->addWidget(new TransactionGrid($this->commerce, [
            'order' => $order->get('id'),
        ]));
        return $this;
    }
}
