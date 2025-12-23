<?php

namespace modmore\Commerce\Admin\Matrix;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class Reassign extends Page
{
    public $key = 'matrix/moved';
    public $title = 'commerce.matrix.moved';

    public function setUp()
    {
        $objectId = (int)$this->getOption('matrix', 0);
        $matrix = $this->adapter->getObject('comProductMatrix', ['id' => $objectId]);

        if ($matrix instanceof \comProductMatrix) {
            if (!$this->getOption('moved')) {
                $matrix->fromArray([
                    'principal' => (string)$this->getOption('principal', 'modResource'),
                    'principal_id' => (int)$this->getOption('principal_id'),
                    'principal_field' => (string)$this->getOption('principal_field'),
                ]);

                if (!$matrix->save()) {
                    return $this->returnError($this->adapter->lexicon('commerce.matrix.move_failed'));
                }
            }
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);

            $section->addWidget((new ConfirmationForm($this->commerce, ['isMoved' => true, 'id' => $matrix->get('id')]))->setUp());
            $this->addSection($section);
            return $this;
        }
        return $this->returnError($this->adapter->lexicon('commerce.matrix.not_found'));
    }
}
