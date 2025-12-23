<?php

use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comStatusChangeActionEvent extends comStatusChangeAction
{
    /**
     * Execute this status change action. The comStatusChangeActionEvent action fires a custom (named) event on
     * the status change, which offers more control in advanced use cases.
     *
     * One example of such a use case is where you have a fancy module that performs certain notifications, or
     * which synchronises with a CRM system, but you don't want to (or can't) have that run on every single
     * status change. Rather than hardcoding the logic to determine which status changes to fire on, you can
     * use this event action to create a custom event the module listens to. That event can be added to any status
     * change via the status workflow editor, allowing really fine control over when your fancy module runs.
     *
     * The event name is configurable, but this will always pass an OrderStatus event object containing the order,
     * new and old status, and the status change object.
     *
     * @param comOrder $order
     * @param comStatus $oldStatus
     * @param comStatus $newStatus
     * @param comStatusChange $statusChange
     *
     * @return bool;
     */
    public function process(comOrder $order, comStatus $oldStatus, comStatus $newStatus, comStatusChange $statusChange)
    {
        $eventName = $this->getProperty('event_name', 'missing_event_name');
        $this->commerce->dispatcher->dispatch(
            $eventName,
            new \modmore\Commerce\Events\OrderStatus($order, $oldStatus, $newStatus, $statusChange)
        );
        return true;
    }

    public function getModelFields()
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[event_name]',
            'label' => $this->adapter->lexicon('commerce.event_name'),
            'description' => $this->adapter->lexicon('commerce.event_name.description'),
            'value' => $this->getProperty('event_name'),
            'validation' => [
                new Required(),
            ],
        ]);

        return $fields;
    }
}
