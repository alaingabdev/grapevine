<?php

namespace modmore\Commerce\Admin\Matrix\Column;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'matrix/column/update';
    public $title = 'commerce.matrix.column_edit';

    public function setUp()
    {
        $objectId = (int)$this->getOption('column', 0);
        $exists = $this->adapter->getCount('comProductMatrixColumn', ['id' => $objectId]);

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
