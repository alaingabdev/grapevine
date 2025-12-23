<?php

namespace modmore\Commerce\Admin\Transaction;

use modmore\Commerce\Admin\Generator;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Exceptions\NotFoundException;

class Overview extends Page
{
    public $key = 'transaction';
    public $title = 'commerce.transaction';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_transactions'];

    /** @var \comTransaction */
    protected $transaction;

    public function __construct(\Commerce $commerce, array $options, Generator $generator)
    {
        parent::__construct($commerce, $options, $generator);

        $id = array_key_exists('id', $options) && is_numeric($options['id']) ? (int)$options['id'] : 0;

        $this->transaction = $this->adapter->getObject('comTransaction', [
            'id' => $id,
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!($this->transaction instanceof \comTransaction)) {
            throw new NotFoundException($this->adapter->lexicon('commerce.transaction_not_found', ['id' => $id]));
        }
    }

    public function getTitle()
    {
        return $this->adapter->lexicon($this->title, ['id' => $this->transaction->get('id')]);
    }

    public function setUp()
    {
        $section = new SimpleSection($this->commerce);

        $method = $this->transaction->getMethod();
        $order = $this->transaction->getOrder();
        $html = $this->commerce->view()->render('admin/transaction/overview.twig', [
            'transaction' => $this->transaction->toArray(),
            'method' => $method ? $method->toArray() : [],
            'order' => $order ? $order->toArray() : [],
        ]);

        $section->addWidget(new HtmlWidget($this->commerce, [
            'html' => $html,
        ]));

        $this->addSection($section);
        return $this;
    }

    public function getTopMenuActiveKey()
    {
        return 'transactions';
    }
}
