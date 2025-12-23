<?php

namespace modmore\Commerce\Admin\Configuration\ScheduledTasks;

use comSchedulerTask;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class TaskLogGrid extends GridWidget
{
    public $key = 'task_log_grid';
    public $defaultSort = 'at';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comSchedulerTask');

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comSchedulerTask', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);

        /** @var \comSchedulerTask[] $collection */
        $collection = $this->adapter->getCollection('comSchedulerTask', $c);

        foreach ($collection as $task) {
            $items[] = $this->prepareItem($task);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('callback', $this->adapter->lexicon('commerce.scheduled_tasks.task'), true),
            new Column('at', $this->adapter->lexicon('commerce.scheduled_tasks.when'), true),
            new Column('status', $this->adapter->lexicon('commerce.scheduled_tasks.status'), true, true),
            new Column('repeatable', $this->adapter->lexicon('commerce.scheduled_tasks.type'), true),
            new Column('error', $this->adapter->lexicon('commerce.scheduled_tasks.error'), true, true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        return [];
    }

    public function prepareItem(comSchedulerTask $task)
    {
        $item = $task->toArray();

        $callback = unserialize($item['callback']);
        if (is_array($callback)) {
            $item['callback'] = $callback[0] . '::' . $callback[1] . '()';
        } else {
            $item['callback'] = $callback;
        }

        $item['at'] = $this->commerce->formatValue($item['at'], 'datetime');
        $item['repeatable'] = (int) $item['repeatable'] === 1 ? $this->adapter->lexicon('commerce.scheduled_tasks.repeatable') : $this->adapter->lexicon('commerce.scheduled_tasks.single_run');

        switch ($item['status']) {
            case comSchedulerTask::STATUS_READY:
                $item['status'] = $this->adapter->lexicon('commerce.scheduled_tasks.ready');
                break;
            case comSchedulerTask::STATUS_PROCESSING:
                $item['status'] = $this->adapter->lexicon('commerce.scheduled_tasks.processing');
                break;
            case comSchedulerTask::STATUS_COMPLETE:
                $item['status'] = $this->adapter->lexicon('commerce.scheduled_tasks.complete');
                break;
            case comSchedulerTask::STATUS_FAILED:
                $errorMsg = $item['error'];
                $errorUrl = $this->adapter->makeAdminUrl('configuration/scheduled_tasks/error', [
                    'id'            => $item['id'],
                ]);
                $item['status'] = '<a href="' . $errorUrl . '" class="commerce-ajax-modal"><i class="icon icon-exclamation-circle"></i>' . $this->adapter->lexicon('commerce.scheduled_tasks.failed') . '</a>';
                $item['error'] = '<a href="' . $errorUrl . '" class="commerce-ajax-modal">' . $this->encode(substr($errorMsg, 0, 30)) . '...</a>';

                break;
            default:
                $item['status'] = '';
        }

        return $item;
    }
}
