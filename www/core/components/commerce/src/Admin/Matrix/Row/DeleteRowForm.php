<?php

namespace modmore\Commerce\Admin\Matrix\Row;

use modmore\Commerce\Admin\Widgets\DeleteFormWidget;

class DeleteRowForm extends DeleteFormWidget
{
    protected $classKey = 'comProductMatrixRow';


    public function setUp()
    {
        $this->setFormAction($this->adapter->makeAdminUrl('matrix/row/delete', ['row' => $this->record->get('id')]));
        return $this;
    }

    public function afterDelete()
    {
        $id = $this->record->get('id');

        $c = $this->adapter->newQuery('comProductMatrixProduct');
        $c->where([
            'class_key' => 'comProductMatrixProduct',
            'row' => $id,
        ]);
        foreach ($this->adapter->getIterator('comProductMatrixProduct', $c) as $product) {
            $product->remove();
        }
    }
}
