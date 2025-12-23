<?php

namespace modmore\Commerce\Admin\Modules\Coupons;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\DeleteFormWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Delete extends Page
{
    public $key = 'discounts/coupons/delete';
    public $title = 'commerce.delete_coupon';
    public static $permissions = ['commerce', 'commerce_discounts', 'commerce_discounts_coupons'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $object = $this->adapter->getObject('comCoupon', ['id' => $objectId, 'removed' => false]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object) {
            $widget = new DeleteFormWidget($this->commerce, [
                'title' => 'commerce.delete_coupon_named'
            ]);
            $widget->setRecord($object);
            $widget->setClassKey('comCoupon');
            $widget->setFormAction($this->adapter->makeAdminUrl('discounts/coupons/delete', ['id' => $object->get('id')]));
            $widget->setUp();
            $section->addWidget($widget);
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Coupon not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
