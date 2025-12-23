<?php

namespace modmore\Commerce\Admin\Orders;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Overview extends Page
{
    public $key = 'orders';
    public $title = 'commerce.orders';
    public static $permissions = ['commerce', 'commerce_orders'];
    protected $state;

    public function setUp()
    {
        $this->state = $this->getOption('state');
        if (!in_array($this->state, [\comOrder::STATE_CART, \comOrder::STATE_PROCESSING, \comOrder::STATE_COMPLETED, \comOrder::STATE_CANCELLED, \comOrder::STATE_UNKNOWN], true)) {
            $this->state = \comOrder::STATE_PROCESSING;
        }

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget(new Grid($this->commerce, ['state' => $this->state]));
        $this->addSection($section);
        return $this;
    }

    public function getSubMenuActiveKey()
    {
        return $this->key . '/state_' . $this->state;
    }

    public function getTitle()
    {
        return parent::getTitle() . ' &raquo; ' . $this->adapter->lexicon('commerce.state_' . $this->state);
    }
}
