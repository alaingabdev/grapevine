<?php

namespace modmore\Commerce\Admin\Matrix\Row;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'matrix/row/create';
    public $title = 'commerce.matrix.row_add';

    public function setUp()
    {
        $matrixId = (int)$this->getOption('matrix', 0);
        $exists = $this->adapter->getCount('comProductMatrix', ['id' => $matrixId]);
        if (!$exists) {
            return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
        }
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new Form($this->commerce, ['id' => 0, 'matrix' => $matrixId]))->setUp());
        $this->addSection($section);
        return $this;
    }
}
