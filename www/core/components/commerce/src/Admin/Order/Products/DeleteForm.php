<?php

namespace modmore\Commerce\Admin\Order\Products;

use modmore\Commerce\Admin\Widgets\DeleteFormWidget;

/**
 * Class DeleteForm
 *
 * @property $record \comOrderItem
 */
class DeleteForm extends DeleteFormWidget
{
    public function deleteRecord()
    {
        $order =& $this->record->getOne('Order');
        if ($order instanceof \comOrder && $this->record instanceof \comOrderItem) {
            $order->removeItem($this->record);
            return true;
        }

        return $this->record->remove();
    }
    public function afterDelete()
    {
        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order =& $this->record->getOne('Order');
        if ($order instanceof \comOrder) {
            $order->getItems(false);
            $order->calculate();
        }

        $product = $this->adapter->getObject('comProduct', ['id' => $this->record->get('product')]);
        if ($product instanceof \comProduct) {
            $product->updateStock(0, $this->record->get('quantity'));
        }
    }
}
