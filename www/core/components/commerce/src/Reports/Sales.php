<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Charts\Line;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Sales extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.sales');
    }

    public function getGroup()
    {
        return 'financial';
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.sales.description');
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
            'input_class' => 'sales',
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'input_class' => 'sales',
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
            'name' => 'group_by_currency',
            'label' => $this->adapter->lexicon('commerce.report.group_by_currency')
        ]);

        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('period', $this->adapter->lexicon('commerce.report.period'), true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        $headers[] = new Header('total_orders', $this->adapter->lexicon('commerce.report.total_orders'), true);
        $headers[] = new Header('total_items', $this->adapter->lexicon('commerce.report.total_items'), true);
        $headers[] = new Header('total_sales', $this->adapter->lexicon('commerce.report.total_sales'), true);

        return $headers;
    }

    public function getDataRows()
    {
        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'class_key:NOT IN' => ['comCartOrder', 'comCancelledOrder'],
            'test' => $this->commerce->isTestMode(),
        ]);

        if ($context = $this->getOption('context')) {
            $c->where([
                'context' => $context
            ]);
        }
        $this->applyPeriodFilter($c, $this->getOption('period', ''), 'received_on');
        $this->applyFromUntilFilter($c, 'received_on');

        $range = 60 * 60 * 24;
        $rangeMinus1 = $range - 1;
        $c->select([
            "CONCAT({$range}*FLOOR(received_on/{$range}), '-', {$range}*floor(received_on/{$range}) + {$rangeMinus1}) as `period`",
            'COUNT(comOrder.id) AS total_orders',
            'SUM(comOrder.total) AS total_sales',
            'SUM(comOrder.total_quantity) AS total_item_count',
            'comOrder.currency AS currency',
        ]);

        $c->groupby('comOrder.currency');

        $c->groupby('`period`');
        $c->sortby('`period`');

        /** @var Row[] $rows */
        $rows = [];

        /** @var \comProduct $prod */
        $lastPeriod = 0;
        foreach ($this->adapter->getIterator('comOrder', $c) as $period) {
            $rawPeriod = $period->get('period');
            $rawPeriod = explode('-', $rawPeriod);

            // Fill up empty periods in the dataset
            if ($lastPeriod > 0 && ($lastPeriod + $range < $rawPeriod[0])) {
                while ($lastPeriod + $range < $rawPeriod[0]) {
                    $lastPeriod += $range;
                    $rows[] = new Row([
                        'period' => date('Y-m-d', $lastPeriod),
                        'total_orders' => 0,
                        'total_items' => 0,
                        'total_sales' => 0,
                        'currency' => '',
                    ]);
                }
            }

            $rows[] = new Row([
                'period' => date('Y-m-d', $rawPeriod[0]),
                'total_orders' => $period->get('total_orders'),
                'total_items' => $period->get('total_item_count'),
                'total_sales' => $period->get('total_sales') / 100,
                'currency' => $period->get('currency'),
            ]);

            $from = $this->getOption('period_from', '');
            if (!empty($from) && $fromDate = strtotime($from . ' 00:00:00')) {
                $first = strtotime($rows[0]->getValues()['period'] . '00:00:00');
                if ($first !== $fromDate) {
                    while ($first >= $fromDate) {
                        $first -= $range;
                        array_unshift($rows, new Row([
                            'period' => date('Y-m-d', $first),
                            'total_orders' => 0,
                            'total_items' => 0,
                            'total_sales' => 0,
                            'currency' => '',
                        ]));
                    }
                }
            }

            $lastPeriod = $rawPeriod[0];
        }

        $untilVal = $this->getOption('period_until', '');
        $until = strtotime($untilVal . ' 23:59:59') ?: time();

        while ($lastPeriod + $range < $until) {
            $lastPeriod += $range;
            $rows[] = new Row([
                'period' => date('Y-m-d', $lastPeriod),
                'total_orders' => 0,
                'total_items' => 0,
                'total_sales' => 0,
                'currency' => '',
            ]);
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        $charts = [];
        $charts[] = new Line(
            $this->commerce,
            $this->adapter->lexicon('commerce.report.sales'),
            [
                new Header('total_sales', $this->adapter->lexicon('commerce.report.total_sales'), true),
                new Header('total_items', $this->adapter->lexicon('commerce.report.total_items'), true),
                new Header('total_orders', $this->adapter->lexicon('commerce.report.total_orders'), true),
            ],
            new Header('period', 'Period', true),
            []
        );
        return $charts;
    }
}
