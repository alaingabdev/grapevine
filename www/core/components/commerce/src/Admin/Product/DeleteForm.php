<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Widgets\DeleteFormWidget;

class DeleteForm extends DeleteFormWidget
{
    public function afterDelete()
    {
        $this->record->triggerEvent(\Commerce::EVENT_PRODUCT_REMOVED);
    }
}
