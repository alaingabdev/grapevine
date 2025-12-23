<?php

namespace modmore\Commerce\Admin\Matrix\Row;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Delete extends Page
{
    public $key = 'matrix/row/delete';
    public $title = 'commerce.matrix.delete_row';

    public function setUp()
    {
        $rowId = (int)$this->getOption('row', 0);
        $row = $this->adapter->getObject('comProductMatrixRow', ['id' => $rowId]);

        if ($row instanceof \comProductMatrixRow) {
            $widget = new DeleteRowForm($this->commerce, [
                'title' => 'commerce.matrix.delete_row_named'
            ]);
            $widget->setRecord($row);
            $widget->setUp();

            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);
            $section->addWidget($widget);
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
