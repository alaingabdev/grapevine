<?php

namespace modmore\Commerce\Services\Scheduler;

use Commerce;
use modmore\Commerce\Adapter\AdapterInterface;
use modX;
use comSchedulerTask;
use DateTimeImmutable;

class Handler
{
    /**
     * @var Commerce
     */
    protected $commerce;
    /**
     * @var Scheduler
     */
    protected $scheduler;
    /**
     * @var AdapterInterface
     */
    protected $adapter;

    /**
     * Handler constructor.
     * @param Commerce $commerce
     */
    public function __construct(Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->scheduler = $commerce->scheduler();
    }

    public function handle(): void
    {
        $dateTime = new DateTimeImmutable();
        $tasks = $this->scheduler->fetch($dateTime);
        if (empty($tasks)) {
            $this->adapter->log(modX::LOG_LEVEL_INFO, '[Commerce scheduler] Unable to find any tasks to run at this time.');
            return;
        }

        foreach ($tasks as $task) {
            $callback = $task->get('callback');
            $callback = unserialize($callback);

            if (!is_callable($callback)) {
                $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce scheduler] Invalid callback specified on background task!');
                $task->set('error', 'Invalid callback specified!');
                $task->set('status', comSchedulerTask::STATUS_FAILED);
                $task->save();
                return;
            }

            try {
                // Properties will typically be an array, but it can be any value the callback specifies.
                $data = (array)($task->get('data') ?? []);
                call_user_func($callback, $this->commerce, $data);
            } catch (\Error $e) {
                $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce scheduler] Fatal Error running callback: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                $task->set('error', 'Fatal error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine() . "\n\n" . $e->getTraceAsString());
                $task->set('status', comSchedulerTask::STATUS_FAILED);

                // If a recurring task (with no specific time) fails, add the timestamp to it
                if (!$task->get('at')) {
                    $task->set('at', time());
                }
                $task->save();
                return;
            } catch (\Exception $e) {
                $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce scheduler] Exception ' . get_class($e) . ' caught running callback: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                $task->set('error', get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine() . "\n\n" . $e->getTraceAsString());
                $task->set('status', comSchedulerTask::STATUS_FAILED);

                // If a recurring task (with no specific time) fails, add the timestamp to it
                if (!$task->get('at')) {
                    $task->set('at', time());
                }
                $task->save();
                return;
            }

            // Set status to 2: Complete
            $task->set('status', comSchedulerTask::STATUS_COMPLETE);

            // If it's not a repeating task (which is only kept in memory), save the status to the database.
            if (!$task->getInterval()) {
                $task->save();
            }
        }

        $event = new \modmore\Commerce\Events\Scheduler($this->commerce->scheduler(), $tasks);
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_SCHEDULER_AFTER, $event);
    }
}
