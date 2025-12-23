<?php

namespace modmore\Commerce\Admin\Modules\Discounts;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateTimeField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\SelectMultipleField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property $record \comDiscount
 */
class Form extends FormWidget
{
    protected $targetClassKey = '';
    protected $targetClassField = '';
    protected $classKeyAction = '';
    protected $classKey = '';
    public $key = 'discounts-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new SelectField($this->commerce, [
            'name' => 'target',
            'label' => $this->adapter->lexicon('commerce.discount_target.' . $this->classKey),
            'emptyOption' => true,
            'emptyOptionValue' => '0',
            'optionsClass' => $this->targetClassKey,
            'optionsLabelField' => $this->targetClassField,
            'validation' => []
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'note',
            'label' => $this->adapter->lexicon('commerce.discount_note'),
        ]);

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.discount'),
        ]);

//        $fields[] = new NumberField($this->commerce, [
//            'name' => 'discount',
//            'label' => $this->adapter->lexicon('commerce.discount'),
//            'input_class' => 'commerce-field-currency',
//        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'discount_percentage',
            'label' => $this->adapter->lexicon('commerce.discount_percentage'),
            'description' => $this->adapter->lexicon('commerce.discount_percentage.desc'),
        ]);

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.availability')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'active',
            'label' => $this->adapter->lexicon('commerce.active'),
        ]);

//        $fields[] = new NumberField($this->commerce, [
//            'name' => 'max_uses',
//            'label' => $this->adapter->lexicon('commerce.max_uses'),
//        ]);
        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'products',
            'label' => $this->adapter->lexicon('commerce.products'),
            'optionsClass' => 'comProduct',
            'optionsCondition' => ['removed' => false]
        ]);

        $fields[] = new DateTimeField($this->commerce, [
            'name' => 'available_from',
            'label' => $this->adapter->lexicon('commerce.available_from'),
        ]);

        $fields[] = new DateTimeField($this->commerce, [
            'name' => 'available_until',
            'label' => $this->adapter->lexicon('commerce.available_until'),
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
            return $this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('discounts/' . $this->classKeyAction . '/create');
    }

    public function newRecordCreated()
    {
        $this->record->set('created_on', time());
        $this->record->set('created_by', $this->adapter->getUser()->get('id'));
    }
}
