<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class TaxesCollected extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.taxes_collected');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.taxes_collected.description');
    }

    public function getGroup()
    {
        return 'financial';
    }

    public function getOptions()
    {
        $fields = [];

        $fields[] = new DateField($this->commerce, [
            'input_class' => 'taxes_collected',
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'input_class' => 'taxes_collected',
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

        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('order_id', $this->adapter->lexicon('commerce.order'), true);
        $headers[] = new Header('order_created_on', $this->adapter->lexicon('commerce.report.taxes_collected.order_created'), true);
        $headers[] = new Header('order_context', $this->adapter->lexicon('commerce.report.context'), true);
        $headers[] = new Header('status_name', $this->adapter->lexicon('commerce.status'), true);
        $headers[] = new Header('item', $this->adapter->lexicon('commerce.item'), true);
        $headers[] = new Header('order_item_name', $this->adapter->lexicon('commerce.item') . ' (' . $this->adapter->lexicon('commerce.name') . ')', true);
        $headers[] = new Header('order_item_quantity', $this->adapter->lexicon('commerce.item') . ' (' . $this->adapter->lexicon('commerce.quantity') . ')', true);
        $headers[] = new Header('tax_rate', $this->adapter->lexicon('commerce.tax_rate'), true);
        $headers[] = new Header('tax_rate_key', $this->adapter->lexicon('commerce.tax_rate') . ' (' . $this->adapter->lexicon('commerce.tax_rate_key') . ')', true);
        $headers[] = new Header('tax_rate_name', $this->adapter->lexicon('commerce.tax_rate') . ' (' . $this->adapter->lexicon('commerce.name') . ')', true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        $headers[] = new Header('percentage', $this->adapter->lexicon('commerce.tax_rate_percentage'), true);
        $headers[] = new Header('taxed_amount', $this->adapter->lexicon('commerce.taxed_amount'), true);
        $headers[] = new Header('tax_amount', $this->adapter->lexicon('commerce.tax_amount'), true);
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
        $c->select($this->adapter->getSelectColumns('comOrderItem', 'OrderItem', 'order_item_', ['id', 'name', 'quantity']));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'created_on', 'status', 'context']));
        $c->select($this->adapter->getSelectColumns('comStatus', 'Status', 'status_', ['id', 'name']));
        $c->select($this->adapter->getSelectColumns('comTaxRate', 'TaxRate', 'tax_rate_', ['id', 'key', 'name']));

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

        /** @var \comOrderItemTax $tax */
        foreach ($this->adapter->getIterator('comOrderItemTax', $c) as $tax) {
            $data = $tax->toArray('', false, true);
            $data['order_created_on'] = date(DATE_ATOM, $data['order_created_on']);
            $data['taxed_amount'] = round($data['taxed_amount'] / 100, 2);
            $data['tax_amount'] = round($data['tax_amount'] / 100, 2);
            $data['is_inclusive'] = $data['is_inclusive'] ? 1 : 0;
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
