<?php

namespace modmore\Commerce\Admin\Configuration\PaymentMethods;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\ContextsField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\SelectMultipleField;
use modmore\Commerce\Admin\Widgets\Form\Tab;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Events\Gateways;
use modmore\Commerce\Gateways\AuthorizeNet;
use modmore\Commerce\Gateways\BaseGateway;
use modmore\Commerce\Gateways\Braintree;
use modmore\Commerce\Gateways\Manual;
use modmore\Commerce\Gateways\Mollie;
use modmore\Commerce\Gateways\MultiSafePay;
use modmore\Commerce\Gateways\Paymill;
use modmore\Commerce\Gateways\PayPal;
use modmore\Commerce\Gateways\SagePay;
use modmore\Commerce\Gateways\Stripe;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property $record \comPaymentMethod
 */
class Form extends FormWidget
{
    protected $classKey = 'comPaymentMethod';
    public $key = 'payment-methods-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $allGateways = $this->getAvailableGateways();

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.general'),
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'gateway',
            'label' => $this->adapter->lexicon('commerce.gateway'),
            'options' => $allGateways,
            'description' => !$this->getOption('isUpdate') ? 'Once the payment method is saved, you\'ll see additional options specific to the chosen gateway.' : false,
            'validation' => [
                new Required(),
            ],
            'events' => [
                'change' => 'sendKeyOnChange'
            ]
        ]);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'description' => $this->adapter->lexicon('commerce.class_key.description'),
            'parentClass' => 'comPaymentMethod',
            'validation' => [
                new Required(),
                new Length(3, 100),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'description' => $this->adapter->lexicon('commerce.shown_to_customer'),
            'translations' => $this->record->getTranslations('name'),
            'validation' => [
                new Required(),
                new Length(3, 190),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'description' => $this->adapter->lexicon('commerce.shown_to_customer'),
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

        // Form reload: Temporarily set alternative gateway on record to load related form fields
        if (
            array_key_exists('_commerce_form_reload', $options)
            && $options['gateway'] !== $this->record->get('gateway')
        ) {
            $this->record->set('gateway', $options['gateway']);
        }
        // For create forms, set the default or first option to output the correct form initially.
        elseif ($this->record->isNew()) {
            foreach ($fields as $field) {
                if ($field->getName() === 'gateway') {
                    $default = $field->getDefault();
                    if (!$default) {
                        $default = $field->getOptions()[0]['value'] ?? '';
                    }
                    $this->record->set('gateway', $default);
                }
            }
        }

        /** @var BaseGateway $gateway */
        if ($gateway = $this->record->getGatewayInstance()) {
            $label = $this->record->get('gateway');
            foreach ($allGateways as $opt) {
                if ($opt['value'] === $label) {
                    $label = $opt['label'];
                    break;
                }
            }
            $properties = $gateway->getGatewayProperties($this->record);
            if (count($properties) > 0) {
                $fields[] = new Tab($this->commerce, [
                    'label' => $label,
                ]);
                $fields = array_merge($fields, $properties);
            }
        }

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shippingmethods.pricing'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'price',
            'label' => $this->adapter->lexicon('commerce.price'),
            'input_class' => 'commerce-field-currency'
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'price_percentage',
            'label' => $this->adapter->lexicon('commerce.price_percentage'),
            'description' => $this->adapter->lexicon('commerce.percentage_description'),
            'input_class' => 'commerce-field-percentage'
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.availability'),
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

        // Get shipping methods that can be chosen from
        $c = $this->adapter->newQuery('comShippingMethod');
        $c->innerJoin('comDeliveryType', 'DeliveryType');
        $c->select($this->adapter->getSelectColumns('comShippingMethod', 'comShippingMethod', '', ['id', 'name', 'delivery_type', 'removed']));
        $c->select($this->adapter->getSelectColumns('comDeliveryType', 'DeliveryType', 'deliverytype_', ['id', 'name']));
        $c->where([
            'comShippingMethod.removed' => false,
        ]);

        $options = [];
        foreach ($this->adapter->getIterator('comShippingMethod', $c) as $sm) {
            $options[] = [
                'value' => $sm->get('id'),
                'label' => '[' . $sm->get('deliverytype_name') . '] ' . $sm->get('name'),
            ];
        }

        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'allowed_shipping_methods',
            'label' => $this->adapter->lexicon('commerce.allowed_shipping_methods'),
            'description' => $this->adapter->lexicon('commerce.allowed_shipping_methods_desc'),
            'options' => $options,
        ]);

        return $fields;
    }

    /**
     * @return array
     */
    protected function getAvailableGateways()
    {
        $gateways = [
            ['value' => AuthorizeNet::class, 'label' => 'Authorize.net'],
            ['value' => Braintree::class, 'label' => 'Braintree'],
            ['value' => Manual::class, 'label' => 'Manual'],
            ['value' => Mollie::class, 'label' => 'Mollie'],
            ['value' => MultiSafePay::class, 'label' => 'MultiSafePay'],
            ['value' => PayPal::class, 'label' => 'PayPal'],
            ['value' => SagePay::class, 'label' => 'SagePay'],
            ['value' => Stripe::class, 'label' => 'Stripe'],
        ];

        /** @var \modmore\Commerce\Events\Gateways $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_GET_PAYMENT_GATEWAYS, new Gateways());
        $gateways = array_merge($gateways, $event->getGateways());

        usort($gateways, function (array $a, array $b) {
            return strcmp($a['label'], $b['label']);
        });
        return $gateways;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('configuration/payment_methods/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/payment_methods/create');
    }
}
