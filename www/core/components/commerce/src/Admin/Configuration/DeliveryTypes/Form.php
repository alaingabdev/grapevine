<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\DeliveryTypes
 *
 * @property $record \comDeliveryType
 */
class Form extends FormWidget
{
    protected $classKey = 'comDeliveryType';
    public $key = 'delivery-types-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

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
            'parentClass' => 'comDeliveryType',
            'validation' => [
                new Required(),
                new Length(3, 100),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'validation' => [
                new Length(0, 250),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'checkout_description',
            'label' => $this->adapter->lexicon('commerce.checkout_description'),
            'description' => $this->adapter->lexicon('commerce.checkout_description_description'),
            'translations' => $this->record->getTranslations('checkout_description'),
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'shipping_step',
            'label' => $this->adapter->lexicon('commerce.delivery_type.shipping_step'),
            'description' => $this->adapter->lexicon('commerce.delivery_type.shipping_step.description'),
            'options' => [
                [
                    'value' => \comDeliveryType::SHIPPING_STEP_REQUIRED,
                    'label' => $this->adapter->lexicon('commerce.delivery_type.shipping_step.required'),
                ],
                [
                    'value' => \comDeliveryType::SHIPPING_STEP_DEPENDS,
                    'label' => $this->adapter->lexicon('commerce.delivery_type.shipping_step.depends'),
                ],
                [
                    'value' => \comDeliveryType::SHIPPING_STEP_NEVER,
                    'label' => $this->adapter->lexicon('commerce.delivery_type.shipping_step.never'),
                ]
            ]
        ]);

        $modelFields = $this->record->getModelFields();
        $fields = array_merge($fields, $modelFields);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'shipment_type',
            'label' => $this->adapter->lexicon('commerce.shipment_type'),
            'description' => $this->adapter->lexicon('commerce.shipment_type.description'),
            'parentClass' => 'comOrderShipment',
            'validation' => [
                new Required(),
                new Length(3, 100),
            ]
        ]);

        $shipment = $this->record->get('shipment_type');
        if (!empty($shipment) && class_exists($shipment)) {
            $shipmentFields = $shipment::getFieldsForDeliveryType($this->commerce, $this->record);
            $fields = array_merge($fields, $shipmentFields);
        }

        $fields[] = new SelectField($this->commerce, [
            'name' => 'tax_group',
            'label' => $this->adapter->lexicon('commerce.tax_group'),
            'optionsClass' => 'comTaxGroup',
            'value' => $this->commerce->getOption('commerce.default_tax_group'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('configuration/delivery_types/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/delivery_types/create');
    }
}
