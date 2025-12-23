<?php

namespace modmore\Commerce\Admin\Order\Transactions;

use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Order\Transactions
 *
 * @property $record \comTransaction
 */
class Form extends FormWidget
{
    protected $classKey = 'comTransaction';
    public $key = 'transaction-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $order = $this->adapter->getObject('comOrder', [
            'id' => (int)$this->getOption('order'),
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!$order) {
            throw new \RuntimeException('Invalid request, missing order.');
        }

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'order',
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new DescriptionField($this->commerce, [
            'description' => $this->adapter->lexicon('commerce.add_manual_transaction.description')
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'reference',
            'label' => $this->adapter->lexicon('commerce.reference'),
            'validation' => [
                new Length(0, 250),
            ]
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'amount',
            'label' => $this->adapter->lexicon('commerce.amount'),
            'input_class' => 'commerce-field-currency',
            'value' => $order->get('total_due'),
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'status',
            'label' => $this->adapter->lexicon('commerce.status'),
            'validation' => [
                new Required(),
            ],
            'options' => [
                [
                    'label' => $this->adapter->lexicon('commerce.transaction_status.5'),
                    'value' => \comTransaction::STATUS_COMPLETED,
                ],[
                    'label' => $this->adapter->lexicon('commerce.transaction_status.4'),
                    'value' => \comTransaction::STATUS_PROCESSING,
                ],[
                    'label' => $this->adapter->lexicon('commerce.transaction_status.3'),
                    'value' => \comTransaction::STATUS_NEW,
                ],[
                    'label' => $this->adapter->lexicon('commerce.transaction_status.2'),
                    'value' => \comTransaction::STATUS_CANCELLED,
                ],[
                    'label' => $this->adapter->lexicon('commerce.transaction_status.1'),
                    'value' => \comTransaction::STATUS_FAILED,
                ]
            ]
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id') > 0) {
            return $this->adapter->makeAdminUrl('order/transactions/update', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
        }
        return $this->adapter->makeAdminUrl('order/transactions/create', ['order' => $this->record->get('order')]);
    }

    /**
     * Recalculate after a change
     */
    public function afterSave()
    {
        $this->record->set('is_manual_transaction', true);

        // Reload the order item cache and recalculate totals
        /** @var \comOrder $order */
        $order = $this->adapter->getObject('comOrder', [
            'id' => $this->record->get('order'),
            'test' => $this->commerce->isTestMode(),
        ]);
        if ($order instanceof \comOrder) {
            $this->record->set('currency', $order->get('currency'));
            $this->record->set('test', $order->get('test'));
        }

        $user = $this->adapter->getUser();
        if ($this->record->get('created_on') < 1) {
            $this->record->set('created_on', time());

            if ($user) {
                $this->record->set('created_by', $user->get('id'));
                $this->record->log($user->get('username') . ' created a manual transaction with status ' . $this->adapter->lexicon('commerce.transaction_status.' . $this->record->get('status')), \comTransactionLog::SOURCE_DASHBOARD);
            }
        }

        if ($this->record->get('status') === \comTransaction::STATUS_COMPLETED && $this->record->get('completed_on') < 1) {
            $this->record->set('completed_on', time());

            if ($user) {
                $this->record->log($user->get('username') . ' marked transaction as ' . $this->adapter->lexicon('commerce.transaction_status.' . $this->record->get('status')), \comTransactionLog::SOURCE_DASHBOARD);
            }
        }

        $this->record->save();
        $order->calculate();
    }
}
