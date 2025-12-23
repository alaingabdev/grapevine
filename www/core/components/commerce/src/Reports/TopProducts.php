<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\Bar;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Charts\Pie;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class TopProducts extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.topproducts');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.topproducts.description');
    }

    public function getGroup()
    {
        return 'products';
    }

    public function getOptions()
    {
        $fields = [];

        $fields[] = new SelectField($this->commerce, [
            'name' => 'period',
            'label' => $this->adapter->lexicon('commerce.report.period'),
            'options' => [
                ['value' => '', 'label' => $this->adapter->lexicon('commerce.report.period.all')],
                ['value' => '1y', 'label' => $this->adapter->lexicon('commerce.report.period.1y')],
                ['value' => '6m', 'label' => $this->adapter->lexicon('commerce.report.period.6m')],
                ['value' => '3m', 'label' => $this->adapter->lexicon('commerce.report.period.3m')],
                ['value' => '1m', 'label' => $this->adapter->lexicon('commerce.report.period.1m')],
                ['value' => '1w', 'label' => $this->adapter->lexicon('commerce.report.period.1w')],
                ['value' => '3d', 'label' => $this->adapter->lexicon('commerce.report.period.3d')],
                ['value' => '1d', 'label' => $this->adapter->lexicon('commerce.report.period.1d')],
            ]
        ]);
        $fields[] = new DescriptionField($this->commerce, [
            'description' => $this->adapter->lexicon('commerce.report.or_date_range'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'name' => 'period_until',
            'label' => $this->adapter->lexicon('commerce.report.period_until'),
        ]);
        $fields[] = new SelectField($this->commerce, [
            'name' => 'context',
            'label' => $this->adapter->lexicon('commerce.report.context'),
            'optionsClass' => 'modContext',
            'emptyOption' => true
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'group_on_country',
            'label' => $this->adapter->lexicon('commerce.report.group_on_country'),
        ]);

        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('sku', $this->adapter->lexicon('commerce.sku'), true);
        $headers[] = new Header($this->getOption('group_by_currency', false) ? ['name', 'currency'] : 'name', $this->adapter->lexicon('commerce.name'), true);
        $headers[] = new Header('description', $this->adapter->lexicon('commerce.description'), true);
        $headers[] = new Header('price', $this->adapter->lexicon('commerce.price'), true);
        $headers[] = new Header('stock', $this->adapter->lexicon('commerce.stock'), true);
        $headers[] = new Header('weight', $this->adapter->lexicon('commerce.weight'), true);
        $headers[] = new Header('weight_unit', $this->adapter->lexicon('commerce.weight_unit'), true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        if ($this->getOption('group_on_country')) {
            $headers[] = new Header('country', $this->adapter->lexicon('commerce.country'), true);
        }
        $headers[] = new Header('total_quantity', $this->adapter->lexicon('commerce.total_quantity'), true);
        $headers[] = new Header('total', $this->adapter->lexicon('commerce.total'), true);
        $headers[] = new Header('total_ex_tax', $this->adapter->lexicon('commerce.total_ex_tax'), true);
        $headers[] = new Header('class_key', $this->adapter->lexicon('commerce.class_key'), true);
        $headers[] = new Header('target', $this->adapter->lexicon('commerce.target'), true);
        $headers[] = new Header('properties', $this->adapter->lexicon('commerce.properties'), false);

        return $headers;
    }

    /**
     *
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comProduct');
        $c->leftJoin('comOrderItem', 'OrderItem', 'OrderItem.product = comProduct.id');
        $c->leftJoin('comOrder', 'Order', 'OrderItem.order = Order.id');
        $c->select($this->adapter->getSelectColumns('comProduct', 'comProduct'));
        $c->select([
            'SUM(OrderItem.quantity) as sum_quantity',
            'SUM(OrderItem.total_ex_tax) as sum_total_ex_tax',
            'SUM(OrderItem.total) as sum_total',
            'OrderItem.currency as currency',
        ]);

        // Don't include drafts
        $c->where([
            'Order.test' => $this->commerce->isTestMode(),
            'AND:Order.class_key:NOT IN' => ['comCartOrder', 'comCancelledOrder']
        ]);

        $c->groupby('comProduct.id');
        $c->groupby('OrderItem.currency');

        if ($this->getOption('group_on_country')) {
            $c->leftJoin('comOrderAddress', 'Addresses', 'Order.id = Addresses.order AND Addresses.type = \'billing\'');
            $c->leftJoin('comAddress', 'Address', 'Addresses.address = Address.id');
            $c->select($this->adapter->getSelectColumns('comAddress', 'Address', '', ['country']));
            $c->groupby('Address.country');
        }
        if ($context = $this->getOption('context')) {
            $c->where([
                'Order.context' => $context
            ]);
        }

        // Period filter
        $this->applyPeriodFilter($c, $this->getOption('period', ''), 'Order.created_on');
        $this->applyFromUntilFilter($c, 'Order.created_on');

        $c->groupby('comProduct.id');
        $c->groupby('OrderItem.currency');

        /** @var \comProduct $prod */
        foreach ($this->adapter->getIterator('comProduct', $c) as $prod) {
            $data = $prod->toArray();
            $data['total_quantity'] = $prod->get('sum_quantity');
            $data['total_ex_tax'] = $prod->get('sum_total_ex_tax') / 100;
            $data['total'] = $prod->get('sum_total') / 100;
            $rows[] = new Row($data);
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        $charts = [];

        $charts['quantity-bar'] = new Bar(
            $this->commerce,
            $this->adapter->lexicon('commerce.report.topproducts.quantity_bar'),
            [
                new Header('total_quantity', $this->adapter->lexicon('commerce.total_quantity'), true),
            ],
            new Header($this->getOption('group_by_currency', false) ? ['name', 'currency'] : 'name', $this->adapter->lexicon('commerce.name'), true),
            [
                'horizontal' => true
            ]
        );

        $charts['quantity-pie'] = new Pie(
            $this->commerce,
            $this->adapter->lexicon('commerce.report.topproducts.quantity_pie'),
            [
                new Header('total_quantity', $this->adapter->lexicon('commerce.total_quantity'), true),
            ],
            new Header('name', $this->adapter->lexicon('commerce.name'), true),
            []
        );

        $charts['revenue-bar'] = new Bar(
            $this->commerce,
            $this->adapter->lexicon('commerce.report.topproducts.revenue_bar'),
            [
                new Header('total', $this->adapter->lexicon('commerce.total'), true),
                new Header('total_ex_tax', $this->adapter->lexicon('commerce.total_ex_tax'), true),
            ],
            new Header($this->getOption('group_by_currency', false) ? ['name', 'currency'] : 'name', $this->adapter->lexicon('commerce.name'), true),
            [
                'horizontal' => true
            ]
        );

        $charts['revenue-pie'] = new Pie(
            $this->commerce,
            $this->adapter->lexicon('commerce.report.topproducts.revenue_pie'),
            [
                new Header('total', $this->adapter->lexicon('commerce.total'), true),
                new Header('total_ex_tax', $this->adapter->lexicon('commerce.total_ex_tax'), true),
            ],
            new Header('name', $this->adapter->lexicon('commerce.name'), true),
            ['width' => 400, 'height' => 400]
        );

        return $charts;
    }
}
