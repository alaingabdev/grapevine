<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;

class Duplicate extends Page
{
    public $key = 'product/update';
    public $title = 'commerce.product.add';
    public static $permissions = ['commerce', 'commerce_products'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $duplicate = $this->adapter->getObject('comProduct', ['id' => $objectId, 'removed' => false]);

        if ($duplicate instanceof \comProduct) {
            $new = $duplicate->duplicate();

            if (!$new) {
                return $this->returnError($this->adapter->lexicon('commerce.product.duplicate_failed'));
            }
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);

            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $new->get('id')]))->setUp());
            $this->addSection($section);
            return $this;
        } else {
            return $this->returnError($this->adapter->lexicon('commerce.product.not_found'));
        }
    }
}
