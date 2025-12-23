<?php

namespace modmore\Commerce\Admin\Order\Products;

use comOrderShipment;
use comShippingMethod;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\ProductField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property \comOrderItem $record
 */
class Form extends FormWidget
{
    protected $classKey = 'comOrderItem';
    public $key = 'orderitem-product-form';
    public $title = '';
    protected $startProductQuantity = 0;
    protected $startProductId = 0;

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'order',
        ]);

        // If there aren't any order shipments on the order, allow user to pick the shipment type.
        $count = $this->adapter->getCount(\comOrderShipment::class, [
            'order' => $this->record->get('order')
        ]);
        if ($count > 0) {
            $fields[] = new SelectField($this->commerce, [
                'name' => 'shipment',
                'label' => $this->adapter->lexicon('commerce.shipment'),
                'optionsClass' => 'comOrderShipment',
                'optionsCondition' => ['order' => $this->record->get('order')],
                'validation' => [
                    new Required(),
                ]
            ]);
        }

        $fields[] = new ProductField($this->commerce, [
            'name' => 'product',
            'label' => $this->adapter->lexicon('commerce.product'),
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'quantity',
            'label' => $this->adapter->lexicon('commerce.quantity'),
            'validation' => [
                new Required(),
            ]
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('order/products/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/products/create', ['order' => $this->record->get('order')]);
    }

    public function handleSubmit(array $values)
    {
        // Store the previous values
        $this->startProductId = $this->record->get('product');
        $this->startProductQuantity = $this->record->get('quantity');

        // If the shipment select field wasn't used, create a new shipment for the product
        if (!isset($values['shipment'])) {
            $product = $this->adapter->getObject(\comProduct::class, ['id' => $values['product']]);
            if (!$product instanceof \comProduct) {
                return $this->failSave($values);
            }

            $deliveryType = $this->adapter->getObject(\comDeliveryType::class, [
                'id' => $product->get('delivery_type')
            ]);
            if (!$deliveryType instanceof \comDeliveryType) {
                return $this->failSave($values);
            }

            $shipment = $this->adapter->newObject(comOrderShipment::class, [
                'class_key' => $deliveryType->get('shipment_type'),
                'test' => $this->commerce->isTestMode(),
                'order' => $this->record->get('order'),
                'delivery_type' => $product->get('delivery_type'),
                'currency' => $product->getCurrency()->get('alpha_code')
            ]);

            $c = $this->adapter->newQuery(comShippingMethod::class);
            $c->where([
                'delivery_type' => $product->get('delivery_type')
            ]);
            $c->sortby('sortorder');
            $shippingMethods = $this->adapter->getCollection(comShippingMethod::class, $c);

            // Pick the first available shipping method if any that is valid for the delivery type.
            $shippingMethod = reset($shippingMethods);
            if ($shippingMethod instanceof comShippingMethod) {
                $shipment->set('method', $shippingMethod->get('id'));
            }

            if (!$shipment->save()) {
                return $this->failSave($values);
            }

            // Add the new shipment id to the other values
            $values['shipment'] = $shipment->get('id');
        }

        return parent::handleSubmit($values);
    }

    /**
     * @param $values
     * @return mixed
     */
    protected function failSave($values)
    {
        $values['save_error'] = 1;
        return $this->generateForm($values);
    }

    /**
     * After successfully saving the order item, make sure the item has the right product info and the order gets recalculated
     */
    public function afterSave()
    {
        $product = $this->adapter->getObject('comProduct', ['id' => $this->record->get('product')]);
        if ($product instanceof \comProduct) {
            // Updates product information
            $this->record->fromProduct($product);
            $this->record->save();

            // Update the stock for a product
            if ($this->startProductId === $this->record->get('product')) {
                $quantityDiff = $this->startProductQuantity - $this->record->get('quantity');
                $in = $quantityDiff < 0 ? abs($quantityDiff) : 0;
                $out = $quantityDiff > 0 ? $quantityDiff : 0;
                $product->updateStock($in, $out);
            } else {
                /** @var \comProduct $oldProduct */
                if ($oldProduct = $this->adapter->getObject('comProduct', ['id' => $this->startProductId])) {
                    $oldProduct->updateStock(0, $this->startProductQuantity);
                }
                $product->updateStock($this->record->get('quantity'));
            }
        }

        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order =& $this->record->getOne('Order');
        if ($order instanceof \comOrder) {
            $order->getItems(false);
            $order->calculate();
        }

        if ($this->getOption('isUpdate')) {
            $order->log('commerce.log.product_quantity_changed', false, [
                'id' => $this->record->get('id'),
                'name' => $this->record->get('name'),
                'quantity_before' => $this->startProductQuantity,
                'quantity_after' => $this->record->get('quantity')
            ]);
        } else {
            $order->log('commerce.log.product_added', false, [
                'id' => $this->record->get('id'), 'name' => $this->record->get('name'), 'quantity' => $this->record->get('quantity')
            ]);
        }
    }
}
