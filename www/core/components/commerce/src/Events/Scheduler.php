<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Services\Scheduler\Interfaces\SchedulerInterface;
use modmore\Commerce\Dispatcher\Event;

/**
 * Used by the scheduler, this event allows you access to the scheduler when the cron runs background tasks.
 *
 * @package modmore\Commerce\Events
 */
class Scheduler extends Event
{
    protected $scheduler;
    protected $tasks;

    public function __construct(SchedulerInterface $scheduler, array $tasks = [])
    {
        $this->scheduler = $scheduler;
        $this->tasks = $tasks;
    }

    public function getScheduler(): SchedulerInterface
    {
        return $this->scheduler;
    }

    public function getTasks(): array
    {
        return $this->tasks;
    }
}
