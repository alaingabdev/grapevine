<?php

namespace modmore\Commerce\Admin\Transaction\Log;

use modmore\Commerce\Admin\Generator;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Exceptions\NotFoundException;

class Overview extends Page
{
    public $key = 'transaction/log';
    public $title = 'commerce.transaction.log_title';
    public static $permissions = ['commerce', 'commerce_order_transactions'];
    /**
     * @var \comTransaction
     */
    protected $transaction;


    public function __construct(\Commerce $commerce, array $options, Generator $generator)
    {
        parent::__construct($commerce, $options, $generator);

        $id = array_key_exists('transaction', $options) && is_numeric($options['transaction']) ? (int)$options['transaction'] : 0;

        $this->transaction = $this->adapter->getObject('comTransaction', [
            'id' => $id,
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!($this->transaction instanceof \comTransaction)) {
            throw new NotFoundException($this->adapter->lexicon('commerce.transaction_not_found', ['id' => $id]));
        }
    }

    public function setUp()
    {
        $section = new SimpleSection($this->commerce);
        $section->addWidget((new Grid($this->commerce, [
            'transaction' => $this->transaction->get('id'),
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
