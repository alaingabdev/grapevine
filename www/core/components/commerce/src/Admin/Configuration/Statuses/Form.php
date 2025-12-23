<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Enum;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Regex;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property $record \comPaymentMethod
 */
class Form extends FormWidget
{
    protected $classKey = 'comStatus';
    public $key = 'statuses-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.status_label'),
            'description' => $this->adapter->lexicon('commerce.status.name_description'),
            'validation' => [
                new Required(),
                new Length(3, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'color',
            'label' => $this->adapter->lexicon('commerce.color'),
            'description' => $this->adapter->lexicon('commerce.status.color_description'),
            'validation' => [
                new Required(),
                new Regex('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', 'commerce.status.color_error'),
            ]
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'state',
            'label' => $this->adapter->lexicon('commerce.state'),
            'options' => [
                ['value' => 'draft', 'label' => $this->adapter->lexicon('commerce.state_draft')],
                ['value' => 'processing', 'label' => $this->adapter->lexicon('commerce.state_processing')],
                ['value' => 'completed', 'label' => $this->adapter->lexicon('commerce.state_completed')],
                ['value' => 'cancelled', 'label' => $this->adapter->lexicon('commerce.state_cancelled')],
//                ['value' => 'refunded', 'label' => $this->adapter->lexicon('commerce.state_refunded')],
            ],
            'description' => $this->adapter->lexicon('commerce.status.state_description'),
            'validation' => [
                new Required(),
                new Enum(['draft', 'processing', 'completed', 'cancelled'/*, 'refunded'*/]),
            ],
            'value' => 'processing'
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'sortorder',
            'label' => $this->adapter->lexicon('commerce.sortorder'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if (!$this->record->isNew()) {
            return $this->adapter->makeAdminUrl('configuration/statuses/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/statuses/create');
    }
}
