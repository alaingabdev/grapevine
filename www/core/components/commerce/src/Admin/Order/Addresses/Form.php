<?php

namespace modmore\Commerce\Admin\Order\Addresses;

use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property \comOrderAddress $record
 */
class Form extends FormWidget
{
    protected $classKey = 'comOrderAddress';
    public $key = 'address-form';
    public $title = '';
    private $previousData = [];

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'order',
        ]);

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'type',
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    public function handleSubmit(array $values)
    {
        // Store the previous values
        $this->previousData = $this->record->toArray();
        return parent::handleSubmit($values);
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('order/addresses/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/addresses/create', ['order' => $this->record->get('order')]);
    }

    public function newRecordCreated()
    {
        $this->isNew = true;
    }
    /**
     * Recalculate after a change
     */
    public function afterSave()
    {
        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order =& $this->record->getOne('Order');

        if ($order instanceof \comOrder) {
            if ($this->isNew) {
                // call addAddress to make sure things like events are fired appropriately
                $order->addAddress($this->record, $this->record->get('type'));
            } else {
                $order->calculate();
            }
        }

        if ($this->getOption('isUpdate')) {
            $currentData = $this->record->toArray();
            $diff = array_diff_assoc($currentData, $this->previousData);

            $fields = [];
            foreach ($diff as $key => $newValue) {
                $fields[] = $this->adapter->lexicon('commerce.address.' . $key) . ' (' . $this->previousData[$key] . ' ➔ ' . $newValue . ')';
            }

            $typeLexicon = $this->adapter->lexicon('commerce.' . $this->record->get('type') . '_address');
            $order->log('commerce.log.address_modified', false, [
                'type' => $typeLexicon,
                'fields' => implode(', ', $fields),
            ]);
        } else {
            $typeLexicon = $this->adapter->lexicon('commerce.' . $this->record->get('type') . '_address');
            $order->log('commerce.log.address_added', false, ['type' => $typeLexicon]);
        }
    }
}
