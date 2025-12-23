<?php

namespace modmore\Commerce\Admin\Matrix\Row;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Page
{
    public $key = 'matrix/row/update';
    public $title = 'commerce.matrix.row_edit';

    public function setUp()
    {
        $objectId = (int)$this->getOption('row', 0);
        $exists = $this->adapter->getCount('comProductMatrixRow', ['id' => $objectId]);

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
