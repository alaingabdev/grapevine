<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class Cron extends Check
{
    protected $title = 'commerce.checklist.cron';

    public function isRequiredForLive()
    {
        return false;
    }

    public function run()
    {
        if (!$this->commerce->scheduler()->isAvailable()) {
            $this->status = 'warning';
            $this->message = 'commerce.checklist.scheduler_not_available';
        }
    }
}
