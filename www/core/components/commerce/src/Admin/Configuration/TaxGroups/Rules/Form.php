<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TaxRuleConditionField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Taxes\RateProvider;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\TaxGroups
 *
 * @property $record \comPaymentMethod
 */
class Form extends FormWidget
{
    protected $classKey = 'comTaxRule';
    public $key = 'tax-rules-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'group',
            'value' => (int)$this->getOption('group', 0),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'priority',
            'label' => $this->adapter->lexicon('commerce.priority'),
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new TaxRuleConditionField($this->commerce, [
            'name' => 'conditions',
            'label' => $this->adapter->lexicon('commerce.conditions'),
            'description' => $this->adapter->lexicon('commerce.conditions.desc')
        ]);

        $providerOpts = [];
        $providers = RateProvider::getAvailableProviders($this->commerce);
        foreach ($providers as $class => $name) {
            $providerOpts[] = [
                'value' => $class,
                'label' => $name,
            ];
        }
        $fields[] = new SelectField($this->commerce, [
            'name' => 'rate_provider',
            'label' => $this->adapter->lexicon('commerce.rate_provider'),
            'options' => $providerOpts,
            'validation' => [
                new Required(),
            ],
            'events' => [
                'change' => 'sendKeyOnChange'
            ]
        ]);

        // Form reload: Temporarily set alternative rate provider on record to load related form fields
        if (
            array_key_exists('_commerce_form_reload', $options)
            && $options['rate_provider'] !== $this->record->get('rate_provider')
        ) {
            $this->record->set('rate_provider', $options['rate_provider']);
        }

        if ($rpc = $this->record->get('rate_provider')) {
            if (class_exists($rpc)) {
                $fields[] = new SectionField($this->commerce, [
                    'label' => $this->adapter->lexicon('commerce.rate_provider_options')
                ]);

                /** @var RateProvider $provider */
                $provider = new $rpc($this->commerce);
                $fields = array_merge($fields, $provider->getModelFields($this->record));
            }
        }

//        $fields[] = new TextareaField($this->commerce, [
//            'name' => 'rate_provider_options',
//            'label' => $this->adapter->lexicon('commerce.rate_provider_options')
//        ]);

        return $fields;
    }

    public function handleSubmit(array $values)
    {
        // Handle the rate provider options
        if (array_key_exists('rate_provider_options', $values) && is_array($values['rate_provider_options'])) {
            $this->record->set('rate_provider_options', $values['rate_provider_options']);
        }
        return parent::handleSubmit($values);
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('configuration/tax_groups/rules/update', ['id' => $this->record->get('id'), 'group' => (int)$this->getOption('group', 0)]);
        }
        return $this->adapter->makeAdminUrl('configuration/tax_groups/rules/create', ['group' => (int)$this->getOption('group', 0)]);
    }
}
