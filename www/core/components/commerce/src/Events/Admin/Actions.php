<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Dispatcher\Event;

/**
 * The Actions base event is used for collection actions in different parts of the admin interface.
 *
 * @package modmore\Commerce\Events
 */
abstract class Actions extends Event
{
    /**
     * @var array[]|Action[]
     */
    protected $actions;

    public function getActions()
    {
        return $this->actions;
    }

    public function setActions($actions)
    {
        $this->actions = $actions;
    }

    public function addAction(Action $action)
    {
        $this->actions[] = $action;
    }
}
