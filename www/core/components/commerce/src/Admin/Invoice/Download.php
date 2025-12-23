<?php

namespace modmore\Commerce\Admin\Invoice;

use modmore\Commerce\Admin\Page;

class Download extends Page
{
    public $key = 'invoice';
    public $title = 'commerce.invoice';
    public static $permissions = ['commerce', 'commerce_invoice'];
    protected $group;


    public function setUp(array $options = [])
    {
        $id = $this->getOption('id');
        $invoice = $this->adapter->getObject('comInvoice', ['id' => $id]);
        if (!$invoice instanceof \comInvoice) {
            return $this->returnError('Invoice not found');
        }

        $invoice->downloadPDF();
        return $this->returnError('Could not load or generate the PDF; please see your error log for details.');
    }
}
