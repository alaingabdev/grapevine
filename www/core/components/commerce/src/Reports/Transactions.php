<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Transactions extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.transactions');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.transactions.description');
    }

    public function getGroup()
    {
        return 'financial';
    }

    public function getOptions()
    {
        $fields = [];

        $fields[] = new DateField($this->commerce, [
            'input_class' => 'transactions',
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'input_class' => 'transactions',
            'name' => 'period_until',
            'label' => $this->adapter->lexicon('commerce.report.period_until'),
        ]);
        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('order_id', $this->adapter->lexicon('commerce.order'), true);
        $headers[] = new Header('status_name', $this->adapter->lexicon('commerce.status'), true);
        $headers[] = new Header('method_id', $this->adapter->lexicon('commerce.method'), true);
        $headers[] = new Header('method_name', $this->adapter->lexicon('commerce.method'), true);
        $headers[] = new Header('reference', $this->adapter->lexicon('commerce.reference'), true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        $headers[] = new Header('amount', $this->adapter->lexicon('commerce.amount'), true);
        $headers[] = new Header('fee', $this->adapter->lexicon('commerce.fee'), true);
        $headers[] = new Header('created_on', $this->adapter->lexicon('commerce.created_on'), true);
        $headers[] = new Header('completed_on', $this->adapter->lexicon('commerce.completed_on'), true);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comTransaction');
        $c->innerJoin('comOrder', 'Order');
        $c->innerJoin('comPaymentMethod', 'Method');

        $c->select($this->adapter->getSelectColumns('comTransaction', 'comTransaction'));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'created_on', 'status']));
        $c->select($this->adapter->getSelectColumns('comPaymentMethod', 'Method', 'method_', ['id', 'name']));

        $c->where([
            'Order.class_key:!=' => 'comCartOrder',
            'AND:test:=' => $this->commerce->isTestMode(),
        ]);

        $this->applyFromUntilFilter($c, 'comTransaction.created_on');

        // Sort it by date
        $c->sortby('comTransaction.created_on', 'ASC');

        /** @var \comTransaction $tax */
        foreach ($this->adapter->getIterator('comTransaction', $c) as $tax) {
            $data = $tax->toArray('', false, true);
            $data['created_on'] = date(DATE_ATOM, $data['created_on']);
            $data['completed_on'] = $data['completed_on'] > 0 ? date(DATE_ATOM, $data['completed_on']) : '';
            $data['amount'] = round($data['amount'] / 100, 2);
            $data['fee'] = round($data['fee'] / 100, 2);
            $data['status_name'] = $this->adapter->lexicon('commerce.transaction_status.' . $data['status']);
            $rows[] = new Row($data);
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        return [];
    }
}
