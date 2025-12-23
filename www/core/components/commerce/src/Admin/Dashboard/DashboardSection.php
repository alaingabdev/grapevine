<?php

namespace modmore\Commerce\Admin\Dashboard;

use modmore\Commerce\Admin\Dashboard\TopProducts\Revenue;
use modmore\Commerce\Admin\Dashboard\TopProducts\SalesCount;
use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;
use modmore\Commerce\Reports\Sales;

class DashboardSection extends Section
{
    public $key = 'dashboard-main-section';
    public $title = '';

    public function setUp()
    {
        $defaultPeriod = $this->commerce->getOption('commerce.dashboard_default_period', null, '1w', true);
        if (!in_array($defaultPeriod, ['1w', '1m'])) {
            $defaultPeriod = '1w';
        }
        $period = isset($_GET['period']) && in_array((string)$_GET['period'], ['1w', '1m']) ? $_GET['period'] : $defaultPeriod;
        $dateFormat = $this->adapter->getOption('manager_date_format');
        $days = $period === '1m' ? 31 : 7;
        $from = strtotime("-{$days} days");
        $fromPrevious = strtotime("-" . ($days * 2) . " days");
        $until = time();
        $phs = [
            'period' => $period,
            'other_period' => $period === '1m' ? '1w' : '1m',
            'other_period_url' => $this->adapter->makeAdminUrl('dashboard', ['period' => $period === '1w' ? '1m' : '1w']),
            'from_date' => date($dateFormat, $from),
            'until_date' => date($dateFormat, $until),
            'statistics' => $this->getStatistics($from, $until, $fromPrevious),
            'orders' => $this->getLastOrders(),
            'chart_data' => $this->getChartData($from, $until),
            'top_5_products_revenue' => $this->getTopProducts('revenue'),
            'top_5_products_sales_count' => $this->getTopProducts('sales_count'),
            'version' => (string)$this->commerce->version,
        ];
        $widget = new HtmlWidget($this->commerce, [
            'html' => $this->commerce->view()->render('admin/dashboard/view.twig', $phs),
        ]);
        $this->addWidget($widget);
        return $this;
    }

    /**
     * @param string $type
     * @param int $limit
     * @return string
     */
    private function getTopProducts(string $type, int $limit = 5)
    {
        if ($type === 'sales_count') {
            $revenue = new Revenue($this->commerce);
            return $revenue->getHtml(['limit' => $limit]);
        }

        $salesCount =  new SalesCount($this->commerce);
        return $salesCount->getHtml(['limit' => $limit]);
    }

    private function getStatistics(int $from, int $until, int $fromPrevious)
    {
        $stats = [];

        $currencies = $this->commerce->getEnabledCurrencies();
        $multipleCurrencies = count($currencies) > 1;
        foreach ($currencies as $currency) {
            $currencyCode = $currency->get('alpha_code');
            $currencyNote =  ($multipleCurrencies ? ' (' . $currencyCode . ')' : '');

            $orderCount = $this->getCount('comOrder', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $from,
                'AND:received_on:<=' => $until,
            ]);
            $orderCountPrevious = $this->getCount('comOrder', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $fromPrevious,
                'AND:received_on:<=' => $from,
            ]);
            $stats[] = [
                'label' => $this->adapter->lexicon('commerce.dashboard.received_orders') . $currencyNote,
                'value' => $orderCount,
                'previous' => $orderCountPrevious,
                'improved' => $orderCount >= $orderCountPrevious,
            ];

            $average = $this->getAverage('comOrder', 'total', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $from,
                'AND:received_on:<=' => $until,
            ]);
            $averagePrevious = $this->getAverage('comOrder', 'total', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $fromPrevious,
                'AND:received_on:<=' => $from,
            ]);
            $stats[] = [
                'label' => $this->adapter->lexicon('commerce.dashboard.average_order_total') . $currencyNote,
                'value' => $currency->format($average),
                'previous' => $currency->format($averagePrevious),
                'improved' => $average >= $averagePrevious,
            ];

            $value = $this->getSum('comOrder', 'total', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $from,
                'AND:received_on:<=' => $until,
            ]);
            $valuePrevious = $this->getSum('comOrder', 'total', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:currency:=' => $currencyCode,
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $fromPrevious,
                'AND:received_on:<=' => $from,
            ]);
            $stats[] = [
                'label' => $this->adapter->lexicon('commerce.dashboard.total_revenue') . $currencyNote,
                'value' => $currency->format($value),
                'previous' => $currency->format($valuePrevious),
                'improved' => $value >= $valuePrevious,
            ];
        }

        $total = $this->getCount('comOrder', [
            'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:received_on:>=' => $from,
            'AND:received_on:<=' => $until,
        ]);
        $withUser = $this->getCount('comOrder', [
            'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:received_on:>=' => $from,
            'AND:received_on:<=' => $until,
            'AND:user:>' => 0,
        ]);
        $abandoned = $this->getCount('comOrder', [
            'class_key:IN' => ['comCartOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:last_updated_on:>=' => $from,
            'AND:last_updated_on:<=' => $until,
        ]);
        $totalPrevious = $this->getCount('comOrder', [
            'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:received_on:>=' => $fromPrevious,
            'AND:received_on:<=' => $from,
        ]);
        $withUserPrevious = $this->getCount('comOrder', [
            'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:received_on:>=' => $fromPrevious,
            'AND:received_on:<=' => $from,
            'AND:user:>' => 0,
        ]);
        $abandonedPrevious = $this->getCount('comOrder', [
            'class_key:IN' => ['comCartOrder'],
            'AND:test:=' => $this->commerce->isTestMode(),
            'AND:last_updated_on:>=' => $fromPrevious,
            'AND:last_updated_on:<=' => $from,
        ]);
        $abandonedPercent = ceil($abandoned / (max($total + $abandoned, 1)) * 100);
        $abandonedPercentPrevious = ceil($abandonedPrevious / (max($totalPrevious + $abandonedPrevious, 1)) * 100);
        $stats[] = [
            'label' => $this->adapter->lexicon('commerce.dashboard.abandoned_orders'),
            'value' => $this->commerce->formatValue($abandonedPercent, 'percentage'),
            'previous' => $this->commerce->formatValue($abandonedPercentPrevious, 'percentage'),
            'improved' => $abandonedPercent <= $abandonedPercentPrevious
        ];
        $loggedIn = $total > 0 ? ceil($withUser / $total * 100) : 0;
        $loggedInPrevious = $totalPrevious > 0 ? ceil($withUserPrevious / $totalPrevious * 100) : 0;
        $stats[] = [
            'label' => $this->adapter->lexicon('commerce.dashboard.loggedin_customers'),
            'value' => $this->commerce->formatValue($loggedIn, 'percentage'),
            'previous' => $this->commerce->formatValue($loggedInPrevious, 'percentage'),
            'improved' => $loggedIn >= $loggedInPrevious,
        ];

        foreach ($this->adapter->getIterator('comStatus', ['removed' => false]) as $status) {
            $orderCount = $this->getCount('comOrder', [
                'class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
                'AND:test:=' => $this->commerce->isTestMode(),
                'AND:received_on:>=' => $from,
                'AND:received_on:<=' => $until,
                'AND:status:=' => $status->get('id'),
            ]);
            if ($orderCount > 0) {
                $stats[] = [
                    'label' => $this->adapter->lexicon('commerce.dashboard.new_orders_status', ['status' => $status->get('name')]),
                    'value' => $orderCount,
                    'previous' => -1,
                ];
            }
        }

        return $stats;
    }

    private function getLastOrders()
    {
        $orders = [];

        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'test' => $this->commerce->isTestMode(),
            'AND:class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
        ]);
        $c->sortby('received_on', 'DESC');
        $c->limit(5);

        /** @var \comOrder $order */
        foreach ($this->adapter->getIterator('comOrder', $c) as $order) {
            $info = $order->toArray();
            if ($billing = $order->getBillingAddress()) {
                $info['billing_address'] = $billing->toArray();
            }

            $info['status'] = $order->getStatusTag();

            $orders[] = $info;
        }

        return $orders;
    }

    private function getCount($class, array $criteria)
    {
        $c = $this->adapter->newQuery($class);
        $c->select('COUNT(id) as result');
        $c->where($criteria);
        if ($c->prepare() && $c->stmt->execute()) {
            return (int)$c->stmt->fetchColumn();
        }
        return 0;
    }

    private function getSum($class, $field, array $criteria)
    {
        $c = $this->adapter->newQuery($class);
        $c->select('SUM(' . $field . ') as result');
        $c->where($criteria);
        if ($c->prepare() && $c->stmt->execute()) {
            return (int)$c->stmt->fetchColumn();
        }
        return 0;
    }

    private function getAverage($class, $field, array $criteria)
    {
        $c = $this->adapter->newQuery($class);
        $c->select('AVG(' . $field . ') as result');
        $c->where($criteria);
        if ($c->prepare() && $c->stmt->execute()) {
            return (float)$c->stmt->fetchColumn();
        }
        return 0.00;
    }

    private function getChartData($from, $until)
    {
        $report = new Sales($this->commerce);
        $report->setOptions([
            'period_from' => date('Y-m-d', time() - ((time() - $from) * 2)), // go back twice as far as the other stats
            'period_until' => date('Y-m-d', $until),
            'group_by_currency' => true,
        ]);
        $rows = $report->getDataRows();

        $labels = [];
        $data = [];
        $curr = $this->commerce->currency->get('alpha_code');
        foreach ($rows as $row) {
//            $curr = $row->getValue(new Header('currency', ''));
            if (!isset($data[$curr])) {
                $data[$curr] = [
                    'data' => [],
                    'label' => 'Revenue (' . $curr . ')',
                    'backgroundColor' => [],
                ];
            }
            $period = $row->getValue(new Header('period', ''));
            $labels[] = $period;
            $data[$curr]['data'][] = $row->getValue(new Header('total_sales', ''));
            $data[$curr]['backgroundColor'] = (date('N', strtotime($period)) >= 6) ? 'rgba(50, 50, 50, 0.3)' : 'rgba(33, 133, 208, 0.7)';
        }

        return [
            'labels' => $labels,
            'data' => array_values($data),
        ];
    }

    /**
     * @deprecated Unused, will be removed in 1.6
     * @return array
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    public function _getSampleData()
    {
        $rows = [];
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-7 days')),
            'total_orders' => 43,
            'total_items' => 67,
            'total_sales' => 1935,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-6 days')),
            'total_orders' => 50,
            'total_items' => 80,
            'total_sales' => 2413,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-5 days')),
            'total_orders' => 39,
            'total_items' => 73,
            'total_sales' => 1724,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-4 days')),
            'total_orders' => 43,
            'total_items' => 77,
            'total_sales' => 1823,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-3 days')),
            'total_orders' => 56,
            'total_items' => 88,
            'total_sales' => 2893,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-2 days')),
            'total_orders' => 75,
            'total_items' => 102,
            'total_sales' => 3215,
        ]);
        $rows[] = new Row([
            'period' => date('Y-m-d 12:00:00', strtotime('-1 day')),
            'total_orders' => 65,
            'total_items' => 82,
            'total_sales' => 2732,
        ]);
        return $rows;
    }
}
