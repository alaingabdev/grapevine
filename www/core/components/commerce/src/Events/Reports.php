<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Gateways\BaseGateway;
use modmore\Commerce\Reports\ReportInterface;
use modmore\Commerce\Dispatcher\Event;

/**
 * The Reports event is used for getting a list of reports.
 *
 * @package modmore\Commerce\Events
 */
class Reports extends Event
{
    /** @var ReportInterface[] */
    protected $reports = array();

    public function addReport(ReportInterface $report)
    {
        $this->reports[] = $report;
    }

    public function getReports()
    {
        return $this->reports;
    }
}
