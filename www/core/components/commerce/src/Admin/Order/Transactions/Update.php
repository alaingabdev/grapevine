<?php

namespace modmore\Commerce\Admin\Order\Transactions;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Update extends Page
{
    public $key = 'order/transactions/update';
    public $title = 'commerce.edit_transaction';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_transactions'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comTransaction', [
            'id' => $objectId,
            'order' => (int)$this->getOption('order'),
            'is_manual_transaction' => true, // For now, only allow editing manual transactions
        ]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($exists) {
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId, 'order' => (int)$this->getOption('order')]))->setUp());
            $this->addSection($section);
            return $this;
        }
        return $this->returnError('Transaction not found');
    }
}
