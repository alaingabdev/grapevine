<?php

namespace modmore\Commerce\Admin\Matrix\Column;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Create extends Page
{
    public $key = 'matrix/column/create';
    public $title = 'commerce.matrix.column_add';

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
