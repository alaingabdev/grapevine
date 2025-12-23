<?php

namespace modmore\Commerce\Admin\Configuration\ScheduledTasks;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Overview extends Page
{
    public $key = 'configuration/scheduled_tasks';
    public $title = 'commerce.scheduled_tasks';
    public $secondTitle = 'commerce.scheduled_tasks.task_log';
    public static $permissions = ['commerce', 'commerce_config'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $section->addWidget((new TextWidget($this->commerce, [
            'text' => $this->adapter->lexicon('commerce.scheduled_tasks.description')
        ]))->setUp());
        $section->addWidget((new ScheduledTasksGrid($this->commerce))->setUp());
        $this->addSection($section);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->secondTitle
        ]);
        $section->addWidget((new TextWidget($this->commerce, [
            'text' => $this->adapter->lexicon('commerce.scheduled_tasks.log_description')
        ]))->setUp());
        $section->addWidget((new TaskLogGrid($this->commerce))->setUp());
        $this->addSection($section);
        return $this;
    }
}
