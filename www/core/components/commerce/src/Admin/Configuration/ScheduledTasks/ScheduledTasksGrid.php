<?php

namespace modmore\Commerce\Admin\Configuration\ScheduledTasks;

use comSchedulerTask;
use DateTimeImmutable;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class ScheduledTasksGrid extends GridWidget
{
    public $key = 'scheduled_tasks_grid';

    public function getItems(array $options = array())
    {
        $items = [];

        $tasks = $this->commerce->scheduler()->fetchAll(comSchedulerTask::TYPE_REPEAT);

        foreach ($tasks as $task) {
            if (!$task->get('repeatable')) {
                continue;
            }
            $items[] = $this->prepareItem($task);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('task', $this->adapter->lexicon('commerce.scheduled_tasks.task'), true, true),
            new Column('next', $this->adapter->lexicon('commerce.scheduled_tasks.next_run'), true),
            new Column('this', $this->adapter->lexicon('commerce.scheduled_tasks.this_run'), false),
            new Column('previous', $this->adapter->lexicon('commerce.scheduled_tasks.previous_run'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        return [];
    }

    public function prepareItem(comSchedulerTask $task)
    {
        $interval = $task->getInterval();
        $nextRun = $interval->getNextRunDate();
        $prevRun = $interval->getPreviousRunDate();

        $item = $task->toArray();

        $item['next'] = $this->commerce->formatValue($nextRun->getTimestamp(), 'datetime');
        $item['previous'] = $this->commerce->formatValue($prevRun->getTimestamp(), 'datetime');

        $diff = $nextRun->getTimestamp() - $prevRun->getTimestamp();
        $diff = round($diff / 2);
        $item['this'] = $this->commerce->formatValue($prevRun->getTimestamp() + $diff, 'datetime');

        $callback = unserialize($item['callback']);
        if (is_array($callback)) {
            $item['task'] = $callback[0] . '::' . $callback[1] . '()';
        } else {
            $item['task'] = $callback;
        }

        return $item;
    }
}
