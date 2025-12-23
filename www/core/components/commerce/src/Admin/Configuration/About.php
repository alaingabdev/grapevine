<?php

namespace modmore\Commerce\Admin\Configuration;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\TextWidget;
use modmore\Commerce\Admin\Configuration\About\ComposerPackages;
use modmore\Commerce\Events\Admin\PageEvent;

class About extends Page
{
    public $key = 'configuration/about';
    public $title = 'commerce.menu.about';
    public static $permissions = ['commerce','commerce_config'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new TextWidget($this->commerce, [
            'text' => $this->adapter->lexicon('commerce.about.l1'),
        ]))->setUp());
        $this->addSection($section);

        $section = new SimpleSection($this->commerce);
        $section->addWidget((new ComposerPackages($this->commerce, [
            'lockFile' => $this->commerce->config['core_path'] . 'composer.lock',
            'heading' => $this->adapter->lexicon('commerce.about.open_source_libraries'),
            'introduction' => $this->adapter->lexicon('commerce.about.open_source_libraries.intro'),
        ]))->setUp());
        $this->addSection($section);

        $section = new SimpleSection($this->commerce);
        $others = [
            'semantic-ui',
            'chart.js',
            'choices.js',
            'dragula',
            'promise-polyfill'
        ];
        $section->addWidget((new TextWidget($this->commerce, [
            'text' => $this->adapter->lexicon('commerce.about.open_source_libraries.others') . ' ' . implode(', ', $others)
        ]))->setUp());
        $this->addSection($section);


        $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_LOAD_ABOUT, new PageEvent($this));

        return $this;
    }
}
