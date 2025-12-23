<?php

namespace modmore\Commerce\Admin\Reports;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\ReportWidget;
use modmore\Commerce\Events\Reports;
use modmore\Commerce\Reports\Orders;
use modmore\Commerce\Reports\ProductCustomers;
use modmore\Commerce\Reports\Products;
use modmore\Commerce\Reports\ReportInterface;
use modmore\Commerce\Reports\Sales;
use modmore\Commerce\Reports\TaxesCollected;
use modmore\Commerce\Reports\TaxSummary;
use modmore\Commerce\Reports\TopProducts;
use modmore\Commerce\Reports\Transactions;

class Overview extends Page
{
    public $key = 'reports';
    public $title = 'commerce.reports';
    public static $permissions = ['commerce', 'commerce_reports'];
    protected $group;

    public function setUp()
    {
        $this->group = $this->getOption('group');
        $groups = $this->getReportGroups();
        if (!in_array($this->group, $groups, true)) {
            $this->group = reset($groups);
        }

        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);

        $i = 0;
        $reports = $this->getReports();
        foreach ($reports as $report) {
            if ($report->getGroup() === $this->group) {
                $i++;
                $reportWidget = new ReportWidget($this->commerce, [
                    'report' => $report,
                    'action' => $this->adapter->makeAdminUrl('reports', ['group' => $this->group]),
                ]);
                $reportWidget->key = 'report-' . $i;
                $section->addWidget($reportWidget);
            }
        }
        $this->addSection($section);
        return $this;
    }

    /**
     * @return ReportInterface[]
     */
    protected function getReports()
    {
        $reports = [];

        // Products
        $reports[] = new Products($this->commerce);
        $reports[] = new TopProducts($this->commerce);
        $reports[] = new ProductCustomers($this->commerce);

        // Orders
        $reports[] = new Orders($this->commerce);

        // Financial
        $reports[] = new Sales($this->commerce);
        $reports[] = new TaxSummary($this->commerce);
        $reports[] = new TaxesCollected($this->commerce);
        $reports[] = new Transactions($this->commerce);

        /** @var Reports $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_REPORTS_GET_REPORTS, new Reports());
        $reports = array_merge($reports, $event->getReports());

        return $reports;
    }

    public function getSubMenuActiveKey()
    {
        return $this->key . '/' . $this->group;
    }

    public function getTitle()
    {
        return parent::getTitle() . ' &raquo; ' . $this->adapter->lexicon('commerce.menu.reports_' . $this->group);
    }

    public function getReportGroups()
    {
        $groups = [];
        $reports = $this->getReports();
        foreach ($reports as $report) {
            $groups[] = $report->getGroup();
        }

        $groups = array_unique($groups);
        sort($groups);

        return $groups;
    }

    public function getSubmenu(array $menu)
    {
        $menu = array_key_exists('submenu', $menu['reports']) ? $menu['reports']['submenu'] : [];

        $groups = $this->getReportGroups();
        foreach ($groups as $group) {
            $menu[] = [
                'name' => $this->adapter->lexicon('commerce.menu.reports_' . $group),
                'key' => 'reports/' . $group,
                'link' => $this->adapter->makeAdminUrl('reports', ['group' => $group]),
            ];
        }

        return $menu;
    }
}
