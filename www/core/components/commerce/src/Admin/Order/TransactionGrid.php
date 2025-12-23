<?php

namespace modmore\Commerce\Admin\Order;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;
use modmore\Commerce\Events\Admin\OrderActions;
use modmore\Commerce\Events\Admin\TransactionActions;

class TransactionGrid extends GridWidget
{
    public $key = 'order-transactions';

    public function getItems(array $options = array())
    {
        $orderId = $this->getOption('order');
        /** @var \comOrder $order */
        $order = $this->adapter->getObject('comOrder', ['id' => $orderId, 'test' => $this->commerce->isTestMode()]);
        if (!$order) {
            return [];
        }

        $items = $order->getTransactions();
        $this->setTotalCount(count($items));

        $prepared = [];
        foreach ($items as $transaction) {
            $prepared[] = $this->prepareItem($transaction);
        }

        return $prepared;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('created_on', $this->adapter->lexicon('commerce.created_on'), true, true),
            new Column('method', $this->adapter->lexicon('commerce.method'), true),
            new Column('amount', $this->adapter->lexicon('commerce.amount'), true, true),
            new Column('fee', $this->adapter->lexicon('commerce.fee'), true),
            new Column('reference', $this->adapter->lexicon('commerce.reference'), true, true),
            new Column('status', $this->adapter->lexicon('commerce.status'), true),
            new Column('completed_on', $this->adapter->lexicon('commerce.completed_on'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-transaction',
            'title' => $this->adapter->lexicon('commerce.add_manual_transaction'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('order/transactions/create', ['order' => (int)$this->getOption('order')]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'plus',
            'modal_title' => $this->adapter->lexicon('commerce.add_manual_transaction'),
            'position' => 'top',
            'refresh_on_close' => true,
        ];

        return $toolbar;
    }

    /**
     * @param \comTransaction $transaction
     * @return array
     */
    public function prepareItem(\comTransaction $transaction)
    {
        $item = $transaction->toArray();
        $actions = [];

        $method = $transaction->getMethod();
        if ($method) {
            $item['method'] = $method->get('name');
        } elseif ($transaction->get('is_manual_transaction')) {
            $item['method'] = $this->adapter->lexicon('commerce.manual_transaction');
            if ($createdBy = $transaction->getOne('CreatedBy')) {
                $item['method'] .= ' - ' . $this->adapter->lexicon('commerce.created_by') . ' ' . $createdBy->get('username');
            }
        }

        $item['status'] = $this->adapter->lexicon('commerce.transaction_status.' . $item['status']);
        $item['fee'] = $item['fee_formatted'];
        $item['amount'] = $item['amount_formatted'];
        $item['created_on'] = $item['created_on_formatted'];
        if ($item['updated_on'] > 0) {
            $item['created_on'] .= '<br>' . $this->adapter->lexicon('commerce.last_updated_on') . '<br>' . $item['updated_on_formatted'];
        }
        $item['updated_on'] = $item['updated_on_formatted'];
        $item['completed_on'] = $item['completed_on_formatted'];

        if ($transaction->get('amount_authorized') > 0) {
            $item['amount'] = $this->adapter->lexicon('commerce.amount_summary', $item);

//            $item['amount'] = '<em>'. $this->adapter->lexicon('commerce.amount_authorized') . ':</em> '
//                . $transaction->get('amount_authorized_formatted')
//                . '<br><em>'. $this->adapter->lexicon('commerce.amount_charged') . ':</em> '
//                . $transaction->get('amount_charged_formatted')
//                . '<br><em>'. $this->adapter->lexicon('commerce.amount_chargeable') . ':</em> '
//                . $transaction->get('amount_chargeable_formatted');

            if ($transaction->get('amount_authorized_expires') > 0) {
                $item['amount'] .=
                    '<br><em>' . $this->adapter->lexicon('commerce.amount_authorized_expires') . ':</em> '
                    . $transaction->get('amount_authorized_expires_formatted');
            }

            if ($transaction->get('amount_chargeable') > 0) {
                $actions[] = (new Action())
                    ->setUrl($this->adapter->makeAdminUrl('order/transactions/capture', ['id' => $transaction->get('id')]))
                    ->setTitle($this->adapter->lexicon('commerce.capture_transaction'))
                    ->setIcon('icon-credit-card')
                    ->setRefreshOnClose(true);
            }
        }


        $detailUrl = $this->adapter->makeAdminUrl('transaction', ['id' => $transaction->get('id')]);
        $item['reference'] = '<a href="' . $detailUrl . '" class="commerce-ajax-modal">' . $this->encode($item['reference']) . '</a>';


        // Allow editing of manual transactions only
        if ($transaction->get('is_manual_transaction')) {
            $actions[] = (new Action())
                ->setUrl($this->adapter->makeAdminUrl('order/transactions/update', ['id' => $transaction->get('id'), 'order' => $transaction->get('order')]))
                ->setTitle($this->adapter->lexicon('commerce.edit_transaction'))
                ->setIcon('icon-edit')
                ->setRefreshOnClose(true);
        }
        $actions[] = (new Action())
            ->setUrl($detailUrl)
            ->setTitle($this->adapter->lexicon('commerce.view_transaction'));
        $actions[] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('transaction/log', ['transaction' => $transaction->get('id')]))
            ->setTitle($this->adapter->lexicon('commerce.view_transaction_log'));


        /** @var TransactionActions $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_TRANSACTION_ACTIONS, new TransactionActions($actions, $transaction));
        $actions = $event->getActions();

        $item['actions'] = $actions;

        return $item;
    }
}
