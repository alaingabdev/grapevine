<?php

namespace modmore\Commerce\Admin\Order\Shipments;

use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Order\Shipments
 *
 * @property $record \comOrderShipment
 */
class Form extends FormWidget
{
    protected $classKey = 'comOrderShipment';
    public $key = 'ordershipment-form';
    public $title = '';

    public function getFields(array $options = [])
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'order',
        ]);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'description' => $this->adapter->lexicon('commerce.class_key.description'),
            'parentClass' => 'comOrderShipment',
            'includeParentClass' => true,
            'validation' => [
                new Required(),
            ]
        ]);

        $deliveryType = $this->record->get('delivery_type');
        if ($deliveryType > 0) {
            $fields[] = new SelectField($this->commerce, [
                'name' => 'method',
                'label' => $this->adapter->lexicon('commerce.shipping_method'),
                'validation' => [
                    new Required(),
                ],
                'optionsClass' => 'comShippingMethod',
                'optionsCondition' => [
                    'delivery_type' => $this->record->get('delivery_type'),
                    'removed' => false,
                ]
            ]);

            $fields[] = new TextField($this->commerce, [
                'name' => 'tracking_reference',
                'label' => $this->adapter->lexicon('commerce.tracking_reference'),
            ]);
        } else {
            $fields[] = new SelectField($this->commerce, [
                'name' => 'delivery_type',
                'label' => $this->adapter->lexicon('commerce.delivery_type'),
                'validation' => [
                    new Required(),
                ],
                'optionsClass' => 'comDeliveryType',
                'optionsCondition' => [
                    'removed' => false,
                ]
            ]);
        }
        return array_merge($fields, $this->record->getModelFields());
    }

    public function getFormAction(array $options = [])
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('order/shipments/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/shipments/create', ['order' => $this->record->get('order')]);
    }

    /**
     * Recalculate after a change
     */
    public function afterSave()
    {
        $shipment = $this->adapter->getObject('comOrderShipment', ['id' => $this->record->get('id')]);
        if ($shipment instanceof \comOrderShipment) {
            $shipment->calculate();
        }

        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order =& $this->record->getOne('Order');
        if ($order instanceof \comOrder) {
            $order->getItems(false);
            $order->calculate();
        }
    }
}
