<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Admin\Configuration\Checklist\Check;
use modmore\Commerce\Dispatcher\Event;

/**
 * Used by the configuration checklist, this event allows you to add additional checks.
 *
 * @package modmore\Commerce\Events
 */
class Checklist extends Event
{
    protected $checks = [];

    public function addCheck(Check $instance)
    {
        $this->checks[] = $instance;
        return true;
    }

    public function getChecks()
    {
        return $this->checks;
    }
}
