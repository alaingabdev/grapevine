<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Update extends Page
{
    public $key = 'discounts/free_products/update';
    public $title = 'commerce.update_discount';
    public static $permissions = ['commerce', 'commerce_discounts']; //@todo perms

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $exists = $this->adapter->getCount('comFreeProductDiscount', ['id' => $objectId, 'removed' => false]);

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
