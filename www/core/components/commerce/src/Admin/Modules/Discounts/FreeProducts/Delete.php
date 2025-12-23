<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'discounts/free_products/delete';
    public $title = 'commerce.delete_discount';
    public static $permissions = ['commerce', 'commerce_discounts']; //@todo perms

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comFreeProductDiscount', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_discount'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comFreeProductDiscount');
            $widget->setFormAction($this->adapter->makeAdminUrl('discounts/free_products/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
