<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change;

use comStatus;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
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
    protected $classKey = 'comStatusChange';
    public $key = 'status-change-form';

    public function getFields(array $options = [])
    {
        $fields = [];

        $sourceId  = (int)$_GET['source']; //@todo fix $_GET usage
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'source',
            'value' => $sourceId
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'description' => $this->adapter->lexicon('commerce.statuschange.name_description'),
            'validation' => [
                new Required(),
                new Length(3, 250),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'validation' => [
                new Length(0, 1024),
            ]
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'source',
            'label' => $this->adapter->lexicon('commerce.statuschange.source'),
            'options' => $this->getStatusOptions(),
            'description' => $this->adapter->lexicon('commerce.statuschange.source_description'),
            'validation' => [
                new Required(),
            ],
            'events' => [
                'change' => 'sendKeyOnChange'
            ]
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'target',
            'label' => $this->adapter->lexicon('commerce.statuschange.target'),
            'options' => $this->getStatusOptions($sourceId),
            'description' => $this->adapter->lexicon('commerce.statuschange.target_description'),
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'sortorder',
            'label' => $this->adapter->lexicon('commerce.sortorder'),
        ]);

        return $fields;
    }

    /**
     * Ensure only allowed state changes can happen
     * @param array $values
     * @return bool
     */
    public function validate(array $values): bool
    {
        $validate = parent::validate($values);
        if (empty($values['source']) || empty($values['target'])) {
            return $validate;
        }

        /** @var comStatus $source */
        $source = $this->adapter->getObject(comStatus::class, ['id' => $values['source']]);
        /** @var comStatus $target */
        $target = $this->adapter->getObject(comStatus::class, ['id' => $values['target']]);
        if (!$source || !$target) {
            return $validate;
        }

        if ($source->isValidStatusChange($target)) {
            return $validate;
        }
        return false;
    }

    public function getFormAction(array $options = [])
    {
        if (!$this->record->isNew()) {
            return $this->adapter->makeAdminUrl('configuration/statuses/change/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/statuses/change/create');
    }

    public function getStatusOptions($sourceId = null)
    {
        $c = $this->adapter->newQuery('comStatus');
        $c->where([
            'removed' => false,
        ]);
        $c->sortby('FIELD(state, "new", "processing", "completed", "refunded", "cancelled")');
        $c->sortby('sortorder', 'ASC');

        /** @var \comStatus[] $statuses */
        $statuses = $this->adapter->getCollection('comStatus', $c);

        $output = [];

        foreach ($statuses as $status) {
            if ($sourceId) {
                $source = $this->adapter->getObject(comStatus::class, ['id' => $sourceId]);
                if ($source instanceof comStatus && !$source->isValidStatusChange($status)) {
                    continue;
                }
            }

            $output[] =  [
                'value' => $status->get('id'),
                'label' => $status->get('name') .
                    ' (' . $this->adapter->lexicon('commerce.state_' . $status->get('state')) . ')'
            ];
        }

        return $output;
    }
}
