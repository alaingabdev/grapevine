<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class TaxSummary extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.tax_summary');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.tax_summary.description');
    }

    public function getGroup()
    {
        return 'financial';
    }

    public function getOptions()
    {
        $fields = [];

        $fields[] = new DateField($this->commerce, [
            'input_class' => 'tax_summary',
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'input_class' => 'tax_summary',
            'name' => 'period_until',
            'label' => $this->adapter->lexicon('commerce.report.period_until'),
        ]);
        $fields[] = new SelectField($this->commerce, [
            'name' => 'context',
            'label' => $this->adapter->lexicon('commerce.report.context'),
            'optionsClass' => 'modContext',
            'emptyOption' => true
        ]);
        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

//        $headers[] = new Header('ref', 'ref');
        $headers[] = new Header('tax_rate', $this->adapter->lexicon('commerce.tax_rate'), true);
        $headers[] = new Header('percentage', $this->adapter->lexicon('commerce.tax_rate_percentage'), true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        $headers[] = new Header('taxed_amount', $this->adapter->lexicon('commerce.taxed_amount'), true);
        $headers[] = new Header('tax_amount', $this->adapter->lexicon('commerce.tax_amount'), true);
        $headers[] = new Header('total_amount', $this->adapter->lexicon('commerce.total'), true);
        $headers[] = new Header('is_inclusive', $this->adapter->lexicon('commerce.is_inclusive'), true);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comOrderItemTax');
        $c->innerJoin('comOrderItem', 'OrderItem');
        $c->innerJoin('comOrder', 'Order', 'OrderItem.order = Order.id');
        $c->innerJoin('comStatus', 'Status', 'Order.status = Status.id');
        $c->innerJoin('comTaxRate', 'TaxRate');

        $c->select($this->adapter->getSelectColumns('comOrderItemTax', 'comOrderItemTax'));
        $c->select($this->adapter->getSelectColumns('comOrderItem', 'OrderItem', 'order_item_', ['id', 'name', 'quantity', 'total']));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'created_on', 'status', 'context']));
        $c->select($this->adapter->getSelectColumns('comStatus', 'Status', 'status_', ['id', 'name']));
        $c->select($this->adapter->getSelectColumns('comTaxRate', 'TaxRate', 'tax_rate_', ['id', 'key', 'name', 'percentage']));

        $c->where([
            'Order.class_key:NOT IN' => ['comCartOrder', 'comCancelledOrder'],
            'AND:Order.test:=' => $this->commerce->isTestMode()
        ]);
        if ($context = $this->getOption('context')) {
            $c->where([
                'Order.context' => $context
            ]);
        }

        $this->applyFromUntilFilter($c, 'Order.created_on');

        // Sort it first by date, then by the order item (for multiple tax rates on a single item), and then by tax rate.
        $c->sortby('Order.created_on', 'ASC');
        $c->sortby('OrderItem.id', 'ASC');
        $c->sortby('TaxRate.key', 'ASC');

        $categories = [];

        /** @var \comOrderItemTax $tax */
        foreach ($this->adapter->getIterator('comOrderItemTax', $c) as $tax) {
            $key = $tax->get('tax_rate_id') . '-' . $tax->get('is_inclusive') . '-' . $tax->get('tax_rate_percentage') . '-' . $tax->get('currency');
            if (!array_key_exists($key, $categories)) {
                $categories[$key] = [
                    'tax_rate' =>  $tax->get('tax_rate_name') . ' (' . $tax->get('tax_rate_key') . ')',
                    'percentage' => (float)$tax->get('tax_rate_percentage'),
                    'is_inclusive' => $tax->get('is_inclusive') ? 1 : 0,
                    'currency' => $tax->get('currency'),
                    'taxed_amount' => 0,
                    'tax_amount' => 0,
                    'total_amount' => 0,
                ];
            }

            $categories[$key]['taxed_amount'] += $tax->get('taxed_amount');
            $categories[$key]['tax_amount'] += $tax->get('tax_amount');
            $categories[$key]['total_amount'] += $tax->get('order_item_total');
        }

        foreach ($categories as $key => $data) {
            $data['ref'] = $key;
            $data['taxed_amount'] = round($data['taxed_amount'] / 100, 2);
            $data['tax_amount'] = round($data['tax_amount'] / 100, 2);
            $data['total_amount'] = round($data['total_amount'] / 100, 2);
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
