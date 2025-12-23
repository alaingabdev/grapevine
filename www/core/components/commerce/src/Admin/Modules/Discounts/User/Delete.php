<?php

namespace modmore\Commerce\Admin\Modules\Discounts\User;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'discounts/user_discounts/delete';
    public $title = 'commerce.delete_discount';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_user'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comUserDiscount', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_discount'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comUserDiscount');
            $widget->setFormAction($this->adapter->makeAdminUrl('discounts/user_discounts/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
