<?php

namespace modmore\Commerce\Admin\Configuration\ShippingMethods;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\ContextsField;
use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\Tab;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\ShippingMethods
 *
 * @property $record \comShippingMethod
 */
class Form extends FormWidget
{
    protected $classKey = 'comShippingMethod';
    public $key = 'shipping-methods-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shipping_method')
        ]);

        $fields[] = new DeliveryTypeField($this->commerce, [
            'name' => 'delivery_type',
            'label' => $this->adapter->lexicon('commerce.delivery_type'),
            'description' => $this->adapter->lexicon('commerce.delivery_type.shipping_desc'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'description' => $this->adapter->lexicon('commerce.shippingmethods.name_description'),
            'translations' => $this->record->getTranslations('name'),
            'validation' => [
                new Required(),
                new Length(3, 190),
            ]
        ]);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'description' => $this->adapter->lexicon('commerce.class_key.description'),
            'parentClass' => 'comShippingMethod',
            'validation' => [
                new Required(),
                new Length(3, 100),
            ],
            'events' => [
                'change' => 'sendKeyOnChange'
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'description' => $this->adapter->lexicon('commerce.shippingmethods.description_description'),
            'translations' => $this->record->getTranslations('description'),
            'validation' => [
                new Length(0, 250),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'email_note',
            'label' => $this->adapter->lexicon('commerce.email_note'),
            'description' => $this->adapter->lexicon('commerce.sent_in_email'),
            'translations' => $this->record->getTranslations('email_note')
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'sortorder',
            'label' => $this->adapter->lexicon('commerce.sortorder'),
        ]);

        // If this is a form reload (rather than save/submit) *and* the class_key has changed, we instantiate a temporary
        // object of that type to get the model fields for the form.
        if (
            array_key_exists('_commerce_form_reload', $options)
                && $options['class_key'] !== $this->record->get('class_key')
        ) {
            $modelFields = $this->adapter->newObject($options['class_key'])->getModelFields();
        } else {
            $modelFields = $this->record->getModelFields();
        }

        $fields = array_merge($fields, $modelFields);

        // Include fields from related order shipment
        $deliveryType = $this->adapter->getObject(\comDeliveryType::class, ['id' => $this->record->get('delivery_type')]);
        if ($deliveryType instanceof \comDeliveryType) {
            $shipment = $deliveryType->get('shipment_type');
            if (!empty($shipment) && class_exists($shipment)) {
                $shipmentFields = $shipment::getFieldsForShippingMethod($this->commerce, $this->record, $deliveryType);
                $fields = array_merge($fields, $shipmentFields);
            }
        }

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shippingmethods.pricing')
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'price',
            'label' => $this->adapter->lexicon('commerce.price'),
            'description' => $this->adapter->lexicon('commerce.shippingmethods.price_description'),
            'input_class' => 'commerce-field-currency',
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'price_percentage',
            'label' => $this->adapter->lexicon('commerce.price_percentage'),
            'description' => $this->adapter->lexicon('commerce.shippingmethods.price_percentage_description')
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shippingmethods.availability')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'enabled_in_test',
            'label' => $this->adapter->lexicon('commerce.enabled_in_test'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'enabled_in_live',
            'label' => $this->adapter->lexicon('commerce.enabled_in_live'),
        ]);

        $fields[] = new ContextsField($this->commerce, [
            'name' => 'allowed_contexts',
            'label' => $this->adapter->lexicon('commerce.allowed_contexts'),
            'description' => $this->adapter->lexicon('commerce.allowed_contexts.desc'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'countries',
            'label' => $this->adapter->lexicon('commerce.countries'),
            'description' => $this->adapter->lexicon('commerce.shippingmethods.countries.description'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'minimum_order_total',
            'label' => $this->adapter->lexicon('commerce.minimum_order_total'),
            'input_class' => 'commerce-field-currency',
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'maximum_order_total',
            'label' => $this->adapter->lexicon('commerce.maximum_order_total'),
            'input_class' => 'commerce-field-currency',
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'minimum_order_items',
            'label' => $this->adapter->lexicon('commerce.minimum_order_items'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'maximum_order_items',
            'label' => $this->adapter->lexicon('commerce.maximum_order_items'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('configuration/shipping_methods/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/shipping_methods/create');
    }
}
