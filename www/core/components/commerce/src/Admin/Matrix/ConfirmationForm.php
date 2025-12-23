<?php

namespace modmore\Commerce\Admin\Matrix;

use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\TaxGroupField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\Form\WeightUnitField;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\TVs\Matrix;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\ShippingMethods
 *
 * @property \comProductMatrix $record
 */
class ConfirmationForm extends FormWidget
{
    protected $classKey = 'comProductMatrix';
    public $key = 'product-matrix-confirmation-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        if ($this->getOption('isDuplicated')) {
            $fields[] = new DescriptionField($this->commerce, [
                'label' => $this->adapter->lexicon('commerce.matrix.duplicated'),
                'description' => $this->adapter->lexicon('commerce.matrix.duplicated.desc'),
            ]);
        } elseif ($this->getOption('isMoved')) {
            $fields[] = new DescriptionField($this->commerce, [
                'label' => $this->adapter->lexicon('commerce.matrix.moved'),
                'description' => $this->adapter->lexicon('commerce.matrix.moved.desc'),
            ]);
        }

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->getOption('isDuplicated')) {
            return $this->adapter->makeAdminUrl('matrix/duplicate', ['matrix' => $this->record->get('id'), 'duplicated' => true]);
        }

        if ($this->getOption('isMoved')) {
            return $this->adapter->makeAdminUrl('matrix/reassign', ['matrix' => $this->record->get('id'), 'moved' => true]);
        }

        return '';
    }

    public function getMeta()
    {
        $meta = parent::getMeta();
        $meta['hideCloseBtn'] = true;
        return $meta;
    }
}
