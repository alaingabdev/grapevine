<?php

namespace modmore\Commerce\Admin\Configuration;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

class DataSharing extends Page
{
    public $key = 'configuration/data-sharing';
    public $title = 'commerce.menu.data_sharing';
    public static $permissions = ['commerce','commerce_config'];

    public function setUp()
    {
        $consent = (int)$this->adapter->getOption('commerce.data_consent');
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new HtmlWidget($this->commerce, [
            'html' => $this->adapter->lexicon('commerce.data_sharing.information', ['level' => $consent]),
        ]))->setUp());
        $this->addSection($section);

        $section = new SimpleSection($this->commerce);
        $section->addWidget((new HtmlWidget($this->commerce, [
            'html' => '<pre><code>' . json_encode(json_decode($this->commerce->_getShareData($consent), true), JSON_PRETTY_PRINT) . '</code></pre>',
        ]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
