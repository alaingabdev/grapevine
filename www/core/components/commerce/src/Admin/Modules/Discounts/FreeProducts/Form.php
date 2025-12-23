<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateTimeField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\Form\SelectMultipleField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Modules\Discounts\FreeProducts
 *
 * @property $record \comDiscount
 */
class Form extends \modmore\Commerce\Admin\Modules\Discounts\Form
{
    protected $targetClassKey = 'comProduct';
    protected $targetClassField = 'name';
    protected $classKeyAction = 'free_products';
    protected $classKey = 'comFreeProductDiscount';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'discount_percentage',
            'value' => '100',
        ]);

        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'products',
            'label' => $this->adapter->lexicon('commerce.free_products'),
            'optionsClass' => 'comProduct',
            'optionsCondition' => ['removed' => false],
            'validation' => [
                new Required(),
            ],
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'note',
            'label' => $this->adapter->lexicon('commerce.discount_note'),
        ]);

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.availability')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'active',
            'label' => $this->adapter->lexicon('commerce.active'),
            'value' => $this->record->get('active'),
        ]);

        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'properties[order_excluded_products]',
            'label' => $this->adapter->lexicon('commerce.module.free_products.order_excluded_products'),
            'description' => $this->adapter->lexicon('commerce.module.free_products.order_excluded_products.description'),
            'value' => $this->record->getProperty('order_excluded_products'),
            'optionsClass' => 'comProduct',
            'optionsCondition' => ['removed' => false],
        ]);

        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'properties[order_one_of_products]',
            'label' => $this->adapter->lexicon('commerce.module.free_products.order_one_of_products'),
            'description' => $this->adapter->lexicon('commerce.module.free_products.order_one_of_products.description'),
            'value' => $this->record->getProperty('order_one_of_products'),
            'optionsClass' => 'comProduct',
            'optionsCondition' => ['removed' => false],
        ]);

        $fields[] = new SelectMultipleField($this->commerce, [
            'name' => 'properties[order_required_products]',
            'label' => $this->adapter->lexicon('commerce.module.free_products.order_required_products'),
            'description' => $this->adapter->lexicon('commerce.module.free_products.order_required_products.description'),
            'value' => $this->record->getProperty('order_required_products'),
            'optionsClass' => 'comProduct',
            'optionsCondition' => ['removed' => false],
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
}
