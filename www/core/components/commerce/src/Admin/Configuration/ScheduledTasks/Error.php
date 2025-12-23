<?php

namespace modmore\Commerce\Admin\Configuration\ScheduledTasks;

use comSchedulerTask;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

/**
 * A simple page that shows a text error message when a certain page (action) can not be found.
 *
 * Class NotFound
 * @package modmore\Commerce\Admin\Pages
 */
class Error extends Page
{
    public $key = 'configuration/scheduled_tasks/error';
    public $title = 'commerce.scheduled_tasks.scheduled_task_failure';

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $task = $this->adapter->getObject('comSchedulerTask', [
            'id' => $objectId,
            'status' => comSchedulerTask::STATUS_FAILED
        ]);
        if (!$task) {
            return $this->returnError('Not found');
        }

        // Create a simple section with the not found title, and a html widget with the error message and details
        $this->title = $this->adapter->lexicon('commerce.scheduled_tasks.scheduled_task_failure');
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);

        // Format the callback
        $callback = unserialize($task->get('callback'));
        $callback = is_array($callback) ? $callback[0] . '::' . $callback[1] : $callback;

        $detailsHtml = $this->commerce->view()->render('admin/configuration/task_error.twig', [
            'task' => $task->toArray(),
            'callback' => $callback,
        ]);
        $section->addWidget(new HtmlWidget($this->commerce, [
            'html' => $detailsHtml,
        ]));

        $this->addSection($section);

        return $this;
    }
}
