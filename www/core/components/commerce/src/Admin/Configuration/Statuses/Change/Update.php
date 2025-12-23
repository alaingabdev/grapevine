<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change;

use modmore\Commerce\Admin\Configuration\Statuses\Change\Actions\Grid;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'configuration/statuses/change/update';
    public $title = 'commerce.statuschange.edit';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comStatusChange', ['id' => $objectId]);

        if ($exists) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }

    public function getSubMenuActiveKey()
    {
        return 'configuration/statuses';
    }
}
