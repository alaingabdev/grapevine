<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change;

use modmore\Commerce\Admin\Configuration\Statuses\Change\Actions\Grid;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Overview extends Page
{
    public $key = 'configuration/statuses/change/overview';
    public $title = 'commerce.statuschange';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comStatusChange', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        if ($exists) {
            $section->addWidget((new Grid($this->commerce, ['id' => $objectId, 'status_change' => $objectId]))->setUp());
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Status change not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }

    public function getSubMenuActiveKey()
    {
        return 'configuration/statuses';
    }

    public function getTitle()
    {
        $objectId = (int)$this->getOption('id', 0);
        $sc = $this->adapter->getObject('comStatusChange', ['id' => $objectId]);
        if ($sc instanceof \comStatusChange) {
            $source = $sc->getSourceStatus();
            $title = $this->adapter->lexicon('commerce.menu.configuration_statuses') . ' &raquo; ' . $source->get('name') . ' &raquo; ' . $sc->get('name');
        } else {
            $title = $this->adapter->lexicon($this->title);
        }

        return $title;
    }
}
