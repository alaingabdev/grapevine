<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'configuration/statuses/update';
    public $title = 'commerce.edit_status';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comStatus', ['id' => $objectId, 'removed' => false]);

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
}
