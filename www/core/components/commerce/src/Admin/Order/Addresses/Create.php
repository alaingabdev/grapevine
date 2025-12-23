<?php

namespace modmore\Commerce\Admin\Order\Addresses;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'order/addresses/create';
    public $title = 'commerce.add_address';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_address'];

    public function getTitle()
    {
        $type = $this->getOption('type', 'shipping');
        return $this->adapter->lexicon($this->title, ['type' => $this->adapter->lexicon('commerce.' . $type . '_address')]);
    }

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $section->addWidget((new Form($this->commerce, [
            'type' => $this->getOption('type'),
            'order' => (int)$this->getOption('order'),
            'test' => $this->commerce->isTestMode(),
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
