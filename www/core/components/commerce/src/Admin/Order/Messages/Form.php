<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Widgets\Form\ClassField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Order\Messages
 *
 * @property $record \comOrderMessage
 */
class Form extends FormWidget
{
    protected $classKey = 'comOrderMessage';
    public $key = 'shipping-methods-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'order',
        ]);

        $fields[] = new ClassField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'description' => $this->adapter->lexicon('commerce.class_key.description'),
            'parentClass' => 'comOrderMessage',
            'includeParentClass' => false,
            'validation' => [
                new Required(),
            ]
        ]);

        $modelFields = $this->record->getModelFields();
        $fields = array_merge($fields, $modelFields);

        return $fields;
    }

    /**
     * @return bool
     */
    public function afterSave()
    {
        if (!$this->record->get('sent') && $this->record->getProperty('send_now')) {
            $this->record->send();
        }
        return true;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('order/messages/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/messages/create', ['order' => $this->record->get('order')]);
    }
}
