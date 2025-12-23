<?php

namespace modmore\Commerce\Admin\Order\Transactions;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Capture extends Page
{
    public $key = 'order/transactions/capture';
    public $title = 'commerce.capture_transaction';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_transactions']; // @todo require new permission for charges

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new CaptureForm($this->commerce, [
            'id' => (int)$this->getOption('id'),
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
