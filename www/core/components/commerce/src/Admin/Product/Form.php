<?php

namespace modmore\Commerce\Admin\Product;

use comProduct;
use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\Tab;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property $record \comProduct
 */
class Form extends FormWidget
{
    protected $classKey = comProduct::class;
    public $key = 'products-form';
    public $title = '';

    public function getFields(array $options = [])
    {
        $fields = [];

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.general'),
        ]);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'description' => $this->adapter->lexicon('commerce.class_key.description'),
            'parentClass' => comProduct::class,
            'validation' => [
                new Required(),
                new Length(3, 100),
            ]
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    public function getFormAction(array $options = [])
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('product/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('product/create');
    }

    public function handleSubmit(array $values)
    {
        if (!$this->isNew) {
            $this->record->triggerEvent(\Commerce::EVENT_PRODUCT_BEFORE_UPDATE);
        }
        return parent::handleSubmit($values);
    }

    /**
     * Automatically call the various get* methods on the record after save to see if there's anything to sync
     */
    public function afterSave()
    {
        $this->record->synchronise();
        $this->record->triggerEvent($this->isNew
            ? \Commerce::EVENT_PRODUCT_CREATED
            : \Commerce::EVENT_PRODUCT_AFTER_UPDATE);
    }
}
