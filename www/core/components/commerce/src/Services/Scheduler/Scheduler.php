<?php

namespace modmore\Commerce\Services\Scheduler;

use comSchedulerTask;
use modmore\Commerce\Adapter\AdapterInterface;
use modX;
use Commerce;
use DateTimeImmutable;
use modmore\Commerce\Services\Scheduler\Interfaces\IntervalInterface;
use modmore\Commerce\Services\Scheduler\Interfaces\SchedulerInterface;

final class Scheduler implements SchedulerInterface
{
    public Commerce $commerce;
    public AdapterInterface $adapter;
    protected array $tasks = [];
    private ?bool $available = null;

    public function __construct(Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    /**
     * @param callable $callback
     * @param array $data
     * @param DateTimeImmutable|null $at
     */
    public function run(callable $callback, array $data = [], DateTimeImmutable $at = null): void
    {
        // If a datetime is not specified, set to current time.
        if (!$at) {
            $at = new DateTimeImmutable();
        }

        if (is_array($callback) && !is_string($callback[0])) {
            $callback[0] = get_class($callback[0]);
        }
        $callback = serialize($callback);

        // Add the task to the database
        $properties = [
            'at'        =>  $at->getTimestamp(),
            'callback'  =>  $callback,
            'data'      =>  $data
        ];
        $newRecord = $this->adapter->newObject('comSchedulerTask', $properties);
        $newRecord->save();
    }

    /**
     * @param callable $callback
     * @param IntervalInterface $interval
     */
    public function repeat(callable $callback, IntervalInterface $interval): void
    {
        if (is_array($callback) && !is_string($callback[0])) {
            $callback[0] = get_class($callback[0]);
        }
        $callback = serialize($callback);

        $task = $this->adapter->newObject('comSchedulerTask');
        if ($task instanceof comSchedulerTask) {
            $task->setInterval($interval);
            $task->set('callback', $callback);
            $task->set('repeatable', true);

            $this->tasks[] = $task;
        }
    }

    /**
     * @param DateTimeImmutable $now
     * @return comSchedulerTask[]
     */
    public function fetch(DateTimeImmutable $now): array
    {
        $this->timestampFile();

        $event = new \modmore\Commerce\Events\Scheduler($this);
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_SCHEDULER_BEFORE, $event);

        $tasks = [];

        // Repeatable tasks
        foreach ($this->tasks as $task) {
            if ($task->getInterval()->shouldRun($now)) {
                $tasks[] = $task;
            }
        }

        // Single run tasks
        $c = $this->adapter->newQuery('comSchedulerTask');
        $c->where([
            'status'    =>  comSchedulerTask::STATUS_READY,
            'at:<='     =>  $now->getTimestamp()
        ]);
        $toProcess = $this->adapter->getCollection('comSchedulerTask', $c);
        foreach ($toProcess as $taskToProcess) {
            // Set status 1: processing
            // This is so subsequent cron cycles don't also try to run this if the queue is long.
            $taskToProcess->set('status', comSchedulerTask::STATUS_PROCESSING);
            $taskToProcess->save();

            $tasks[] = $taskToProcess;
        }

        return $tasks;
    }

    /**
     * @param int $type
     * @return comSchedulerTask[]
     */
    public function fetchAll(int $type = comSchedulerTask::TYPE_ALL): array
    {
        $tasks = [];

        if (
            in_array($type, [
            comSchedulerTask::TYPE_ALL,
            comSchedulerTask::TYPE_REPEAT
            ], true)
        ) {
            $tasks = array_merge($tasks, $this->tasks);
        }

        if (
            in_array($type, [
            comSchedulerTask::TYPE_ALL,
            comSchedulerTask::TYPE_SINGLE
            ], true)
        ) {
            $tasks = array_merge($tasks, $this->adapter->getCollection('comSchedulerTask'));
        }

        return $tasks;
    }

    private function timestampFile(): void
    {
        $path = $this->commerce->config['core_path'] . '/.crontime';
        $success = file_put_contents($path, time());

        if (!$success) {
            $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce scheduler] Scheduler is unable to write to path: ' . $path);
        }
    }

    public function isAvailable(): bool
    {
        // Cache availability within the process memory
        if ($this->available !== null) {
            return $this->available;
        }

        $this->available = false;

        $path = $this->commerce->config['core_path'] . '/.crontime';
        if (!file_exists($path)) {
            return false;
        }

        $timestamp = (int) file_get_contents($path);
        if (!$timestamp || ($timestamp < (time() - 90))) {
            return false;
        }

        $this->available = true;
        return true;
    }
}
