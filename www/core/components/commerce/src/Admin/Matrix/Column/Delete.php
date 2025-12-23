<?php

namespace modmore\Commerce\Admin\Matrix\Column;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Delete extends Page
{
    public $key = 'matrix/column/delete';
    public $title = 'commerce.matrix.delete_column';

    public function setUp()
    {
        $columnId = (int)$this->getOption('column', 0);
        $column = $this->adapter->getObject('comProductMatrixColumn', ['id' => $columnId]);

        if ($column instanceof \comProductMatrixColumn) {
            $widget = new DeleteColumnForm($this->commerce, [
                'title' => 'commerce.matrix.delete_column_named'
            ]);
            $widget->setRecord($column);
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
