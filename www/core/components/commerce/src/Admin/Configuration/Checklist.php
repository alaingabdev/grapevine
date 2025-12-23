<?php

namespace modmore\Commerce\Admin\Configuration;

use modmore\Commerce\Admin\Configuration\Checklist\AdminTemplate;
use modmore\Commerce\Admin\Configuration\Checklist\Check;
use modmore\Commerce\Admin\Configuration\Checklist\Cron;
use modmore\Commerce\Admin\Configuration\Checklist\Currencies;
use modmore\Commerce\Admin\Configuration\Checklist\HTTPS;
use modmore\Commerce\Admin\Configuration\Checklist\License;
use modmore\Commerce\Admin\Configuration\Checklist\PaymentMethods;
use modmore\Commerce\Admin\Configuration\Checklist\Products;
use modmore\Commerce\Admin\Configuration\Checklist\ShippingMethods;
use modmore\Commerce\Admin\Configuration\Checklist\Statuses;
use modmore\Commerce\Admin\Widgets\Widget;

class Checklist extends Widget
{
    public $key = 'configuration-checklist';

    public function generate(array $options = [])
    {
        $this->runChecks();
        $opts = array_merge($this->getOptions(), $options);
        $opts['mode'] = $this->commerce->getMode();
        return $this->commerce->view()->render('admin/configuration/checklist.twig', $opts);
    }

    public function runChecks()
    {
        $launchable = true;
        $metCount = 0;
        $failedCount = 0;
        $checkCount = 0;
        $checks = $this->getChecks();
        $placeholders = [];
        foreach ($checks as $check) {
            $checkCount++;
            $check->run();
            $placeholders[] = $check->toArray();
            if ($check->isMet()) {
                $metCount++;
            } else {
                $failedCount++;
                if ($check->isRequiredForLive()) {
                    $launchable = false;
                }
            }
        }
        $this->setOptions([
            'checks' => $placeholders,
            'launchable' => $launchable,
            'checks_met' => $metCount,
            'checks_failed' => $failedCount,
            'checks_run' => $checkCount,
        ]);
    }

    /**
     * @return Check[]
     */
    public function getChecks()
    {
        $checks = [];

        $checks[] = new Products($this->commerce);
        $checks[] = new Statuses($this->commerce);
        $checks[] = new ShippingMethods($this->commerce);
        $checks[] = new PaymentMethods($this->commerce);
        $checks[] = new Currencies($this->commerce);
        $checks[] = new HTTPS($this->commerce);
        $checks[] = new Cron($this->commerce);
        $checks[] = new AdminTemplate($this->commerce);

        /** @var \modmore\Commerce\Events\Checklist $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_CHECKLIST_GET_CHECKS, new \modmore\Commerce\Events\Checklist($this->commerce));
        $checks = array_merge($checks, $event->getChecks());

        $checks[] = new License($this->commerce);

        return $checks;
    }
}
