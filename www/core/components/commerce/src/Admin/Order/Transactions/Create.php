<?php

namespace modmore\Commerce\Admin\Order\Transactions;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'order/transactions/create';
    public $title = 'commerce.add_manual_transaction';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_transactions'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, [
            'id' => 0,
            'order' => (int)$this->getOption('order'),
            'test' => $this->commerce->isTestMode(),
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
