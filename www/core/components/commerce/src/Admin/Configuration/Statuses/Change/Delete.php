<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'configuration/statuses/change/delete';
    public $title = 'commerce.statuschange.delete';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comStatusChange', ['id' => $objectId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_statuschange_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comStatusChange');
            $widget->setFormAction($this->adapter->makeAdminUrl('configuration/statuses/change/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Status change not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
