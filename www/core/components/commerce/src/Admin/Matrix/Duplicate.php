<?php

namespace modmore\Commerce\Admin\Matrix;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Duplicate extends Page
{
    public $key = 'matrix/duplicate';
    public $title = 'commerce.matrix.duplicated';
//    public static $permissions = ['commerce'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('matrix', 0);
        $duplicate = $this->adapter->getObject('comProductMatrix', ['id' => $objectId]);

        if ($duplicate instanceof \comProductMatrix) {
            if ($this->getOption('duplicated')) {
                $new = $duplicate;
            } else {
                $new = $duplicate->duplicate([
                    'copy_products' => true,
                    'principal' => (string)$this->getOption('principal', 'modResource'),
                    'principal_id' => (int)$this->getOption('principal_id'),
                    'principal_field' => (string)$this->getOption('principal_field'),
                ]);
            }

            if (!$new) {
                return $this->returnError($this->adapter->lexicon('commerce.matrix.duplicate_failed'));
            }
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);

            $section->addWidget((new ConfirmationForm($this->commerce, ['isDuplicated' => true, 'id' => $new->get('id')]))->setUp());
            $this->addSection($section);
            return $this;
        }
        return $this->returnError($this->adapter->lexicon('commerce.matrix.not_found'));
    }
}
