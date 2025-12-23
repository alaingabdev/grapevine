<?php

namespace modmore\Commerce\Admin\Order\Items;

use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\ImageField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TaxGroupField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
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
    public $key = 'orderitem-form';
    public $title = '';
    protected $startProductQuantity = 0;

    public function getFields(array $options = array()): array
    {
        $order = $this->record->getOrder();

        // Prevent "missing" error msg in fields for create
        if (!$this->getOption('isUpdate')) {
            $this->record->set('sku', '');
            $this->record->set('name', '');
        }
        $fields = [];

        $fields[] = new SelectField($this->commerce, [
            'name' => 'shipment',
            'label' => $this->adapter->lexicon('commerce.shipment'),
            'optionsClass' => 'comOrderShipment',
            'optionsCondition' => ['order' => $this->record->get('order')],
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'sku',
            'label' => $this->adapter->lexicon('commerce.sku'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'translations' => $this->record->getTranslations('name'),
            'validation' => [
                new Required(),
                new Length(2, 190),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'input_class' => 'order-item-description',
            'translations' => $this->record->getTranslations('description'),
            'validation' => [
                new Length(0, 1024),
            ]
        ]);

        $fields[] = new ImageField($this->commerce, [
            'name' => 'image',
            'label' => $this->adapter->lexicon('commerce.image'),
            'description' => $this->adapter->lexicon('commerce.image.description'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'quantity',
            'label' => $this->adapter->lexicon('commerce.quantity'),
        ]);

        // Inherit the order's currency
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'currency',
            'value' => $order->getCurrency()->get('alpha_code')
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'price',
            'label' => $this->adapter->lexicon('commerce.price')
        ]);

        $fields[] = new TaxGroupField($this->commerce, [
            'name' => 'tax_group',
            'label' => $this->adapter->lexicon('commerce.tax_group'),
            'default' => $this->adapter->getOption('commerce.default_tax_group'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'link',
            'label' => $this->adapter->lexicon('commerce.link'),
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'comment',
            'label' => $this->adapter->lexicon('commerce.comment'),
        ]);

        // Set unique idx
        $idx = false;
        if ($this->getOption('isUpdate')) {
            $idx = $this->record->get('idx');
        }
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'idx',
            'value' => $order->getUniqueIdx($idx)
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    public function getFormAction(array $options = array()): string
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('order/items/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/items/create', ['order' => $this->record->get('order')]);
    }

    public function handleSubmit(array $values)
    {
        $this->startProductQuantity = $this->record->get('quantity');
        return parent::handleSubmit($values);
    }

    /**
     * After successfully saving the order item, make sure the order gets recalculated
     */
    public function afterSave()
    {
        $order = $this->record->getOrder();

        // Ensure delivery type is set
        $shipmentId = $this->record->get('shipment');
        $shipment = $this->adapter->getObject(\comOrderShipment::class, ['id' => $shipmentId]);

        if ($shipment instanceof \comOrderShipment) {
            $deliveryTypeId = $shipment->get('delivery_type');
            $deliveryType = $this->adapter->getObject(\comDeliveryType::class, ['id' => $deliveryTypeId]);

            if ($deliveryType instanceof \comDeliveryType) {
                $this->record->set('delivery_type', $deliveryTypeId);
            }
        }

        // Allow for editing if still in cart
        $allowUpdate = false;
        if ($order instanceof \comOrder && $order->getState() === \comOrder::STATE_CART) {
            $allowUpdate = true;
        }
        $this->record->set('allow_update', $allowUpdate);

        // Ensure is_manual_price is enabled
        $this->record->set('is_manual_price', true);

        // If an order item with a related product was edited, unlink it.
        if ($this->record->get('product') > 0) {
            $this->record->set('product', 0);
        }

        // Save newly added values
        $this->record->save();

        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order =& $this->record->getOne('Order');
        if ($order instanceof \comOrder) {
            $order->getItems(false);
            $order->calculate();
        }

        if ($this->getOption('isUpdate')) {
            $order->log('commerce.log.item_quantity_changed', false, [
                'id' => $this->record->get('id'),
                'name' => $this->record->get('name'),
                'quantity_before' => $this->startProductQuantity,
                'quantity_after' => $this->record->get('quantity')
            ]);
        } else {
            $order->log('commerce.log.item_added', false, [
                'id' => $this->record->get('id'), 'name' => $this->record->get('name'), 'quantity' => $this->record->get('quantity')
            ]);
        }
    }
}
