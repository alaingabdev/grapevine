<?php

namespace modmore\Commerce\Admin\Matrix\Column;

use modmore\Commerce\Admin\Widgets\DeleteFormWidget;

class DeleteColumnForm extends DeleteFormWidget
{
    protected $classKey = 'comProductMatrixColumn';

    public function setUp()
    {
        $this->setFormAction($this->adapter->makeAdminUrl('matrix/column/delete', ['column' => $this->record->get('id')]));
        return $this;
    }

    public function afterDelete()
    {
        $id = $this->record->get('id');

        $c = $this->adapter->newQuery('comProductMatrixProduct');
        $c->where([
            'class_key' => 'comProductMatrixProduct',
            'column' => $id,
        ]);
        foreach ($this->adapter->getIterator('comProductMatrixProduct', $c) as $product) {
            $product->remove();
        }
    }
}
