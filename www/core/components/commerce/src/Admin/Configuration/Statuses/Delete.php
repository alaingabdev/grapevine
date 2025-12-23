<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/statuses/delete';
    public $title = 'commerce.delete_status';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comStatus', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_status_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comStatus');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/statuses/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Status not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
