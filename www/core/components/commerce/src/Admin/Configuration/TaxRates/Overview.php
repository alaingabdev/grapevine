<?php

namespace modmore\Commerce\Admin\Configuration\TaxRates;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Overview extends Page
{
    public $key = 'configuration/taxrates';
    public $title = 'commerce.tax_rates';

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new TextWidget($this->commerce, ['text' => $this->adapter->lexicon('commerce.tax_rates_intro')]))->setUp());
        $section->addWidget((new Grid($this->commerce))->setUp());
        $this->addSection($section);
        return $this;
    }
}
