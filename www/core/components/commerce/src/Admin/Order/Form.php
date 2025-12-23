<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;

/**
 * Create Order Form
 * @package modmore\Commerce\Admin\Order
 *
 * @property \comCartOrder $record
 */
class Form extends FormWidget
{
    protected $classKey = 'comCartOrder';
    public $key = 'create-order-form';
    public $title = '';
    protected $submitToModal = false;

    /**
     * @param array $options
     * @return Field[]
     */
    public function getFields(array $options = []): array
    {
        $fields = [];

        $fields[] = new SelectField($this->commerce, [
            'name' => 'status',
            'label' => $this->adapter->lexicon('commerce.status'),
            'description' => $this->adapter->lexicon('commerce.order.create.status.description'),
            'options' => $this->getStatusOptions(),
            'validation' => [
                new Required()
            ]
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'currency',
            'label' => $this->adapter->lexicon('commerce.currency'),
            'description' => $this->adapter->lexicon('commerce.order.create.currency.description'),
            'options' => $this->getCurrencyOptions(),
            'validation' => [
                new Required()
            ]
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'user',
            'label' => $this->adapter->lexicon('commerce.user'),
            'description' => $this->adapter->lexicon('commerce.order.create.user.description'),
            'options' => $this->getUserOptions(),
            'validation' => [
                new Required()
            ]
        ]);

        return array_merge($fields, $this->record->getModelFields());
    }

    /**
     * @param array $options
     * @return string
     */
    public function getFormAction(array $options = []): string
    {
        return $this->adapter->makeAdminUrl('order/create');
    }

    /**
     * @return bool
     */
    public function afterSave(): bool
    {
        $this->record->set('test', $this->commerce->isTestMode());
        $this->record->set('origin', \comOrder::ORIGIN_MANUAL);
        $this->record->getSecret();
        //$this->record->setReference();
        $this->record->save();

        $this->record->log('commerce.log.order_created_manually', false, [
            $this->record->toArray()
        ]);

        $url = $this->adapter->makeAdminUrl('order', ['order' => $this->record->get('id')]);
        $this->commerce->modx->sendRedirect($url);

        return parent::afterSave();
    }

    /**
     * @return array
     */
    public function getStatusOptions(): array
    {
        $c = $this->adapter->newQuery('comStatus');
        $c->where([
            'removed' => false,
            'state' => 'draft'
        ]);
        $c->sortby('sortorder', 'ASC');

        /** @var \comStatus[] $statuses */
        $statuses = $this->adapter->getCollection('comStatus', $c);

        $output = [];
        foreach ($statuses as $status) {
            $output[] = [
                'value' => $status->get('id'),
                'label' => $status->get('name') .
                    ' (' . $this->adapter->lexicon('commerce.state_' . $status->get('state')) . ')'
            ];
        }

        return $output;
    }

    /**
     * @return array
     */
    public function getCurrencyOptions(): array
    {
        $c = $this->adapter->newQuery('comCurrency');
        $c->where([
            'active' => true
        ]);

        /** @var \comCurrency[] $currencies */
        $currencies = $this->adapter->getCollection('comCurrency', $c);

        $output = [];
        foreach ($currencies as $currency) {
            $output[] = [
                'value' => $currency->get('alpha_code'),
                'label' => $currency->get('name') . ' (' . $currency->get('alpha_code') . ')'
            ];
        }

        return $output;
    }

    /**
     * @return array
     */
    public function getUserOptions(): array
    {
        $c = $this->adapter->newQuery('modUser');
        $c->innerJoin('modUserProfile', 'Profile', 'Profile.internalKey = modUser.id');
        $c->select([
            'modUser.id',
            'modUser.username',
            'Profile.email'
        ]);

        /** @var \modUser[] $users */
        $users = $this->adapter->getCollection('modUser', $c);

        $output = [];
        foreach ($users as $user) {
            $output[] = [
                'value' => $user->get('id'),
                'label' => $user->get('username') . ' (' . $user->get('email') . ')'
            ];
        }

        return $output;
    }
}
