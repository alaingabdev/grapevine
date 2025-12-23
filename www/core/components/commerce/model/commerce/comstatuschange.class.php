<?php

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
class comStatusChange extends comSimpleObject
{
    /**
     * Processes the status change on the provided order, assuming it is in the right status to allow this change.
     *
     * This will fire two events for modules to hook in to (comOrder::EVENT_BEFORE_STATUS_CHANGE and
     * omOrder::EVENT_AFTER_STATUS_CHANGE; both providing an OrderStatus event object), and also any actions
     * that are configured to execute at this part of the workflow, such as sending emails.
     *
     * ALWAYS use this over directly setting $order->set('status', 5) to enforce proper processes are executed.
     *
     * @param comOrder $order
     * @return bool
     */
    public function processChange(comOrder $order)
    {
        if ($order->get('status') !== $this->get('source')) {
            $this->adapter->log(1, 'Invalid attempt to set status from order ' . $order->get('id') . ' from status ' . $order->get('status') . ' to status ' . $this->get('target') . ' while the status change object ' . $this->get('id') . ' needs to originate from status ' . $this->get('source'), '', '', __FILE__, __LINE__);
            return false;
        }

        $oldStatus = $order->getStatus();
        $newStatus = $this->getTargetStatus();

        // See if we need to change the order state
        $currentState = $order->getState();
        $targetState = $newStatus->getState();
        if ($currentState !== $targetState) {
            switch ($currentState) {
                case comOrder::STATE_CART:
                    /** @var comCartOrder $order */
                    if ($targetState === comOrder::STATE_PROCESSING) {
                        $order = $order->markProcessing();
                    } elseif ($targetState === comOrder::STATE_CANCELLED) {
                        $order = $order->markCancelled();
                    }
                    break;

                case comOrder::STATE_PROCESSING:
                    /** @var comProcessingOrder $order */
                    if ($targetState === comOrder::STATE_COMPLETED) {
                        $order = $order->markComplete();
                    } elseif ($targetState === comOrder::STATE_CANCELLED) {
                        $order = $order->markCancelled();
                    }
                    break;

                // @todo support state changes from COMPLETED or CANCELLED states?
            }
        }

        // Fire a before change event
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_BEFORE_STATUS_CHANGE, new \modmore\Commerce\Events\OrderStatus($order, $oldStatus, $newStatus, $this));

        $actions = $this->getAvailableActions();
        foreach ($actions as $action) {
            // Only run the status change if it's currently active
            if (!$action->get('active')) {
                $order->log('Not running status change action "' . $action->get('name') . '", it is inactive.', false);
                continue;
            }

            try {
                $action->process($order, $oldStatus, $newStatus, $this);
            } catch (Error $e) {
                $order->log('Error (' . get_class($e) . ') while processing ' . get_class($action) . ' status change action "' . $action->get('name') . '" in status change "' . $this->get('name') . '" with message: ' . $e->getMessage(), false);
                $this->adapter->log(1, 'Error (' . get_class($e) . ') while processing status change action "' . $action->get('name') . '" in status change "' . $this->get('name') . '" with message: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            } catch (Exception $e) {
                $order->log('Exception (' . get_class($e) . ') while processing ' . get_class($action) . ' status change action "' . $action->get('name') . '" in status change "' . $this->get('name') . '" with message: ' . $e->getMessage(), false);
                $this->adapter->log(1, 'Exception (' . get_class($e) . ') while processing status change action "' . $action->get('name') . '" in status change "' . $this->get('name') . '" with message: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            }
        }

        // Update the status
        $order->set('status', $newStatus->get('id'));
        $order->set('status_updated_on', time());
        $order->set('status_updated_by', $this->adapter->getUser() ? $this->adapter->getUser()->get('id') : 0);
        if ($order->save()) {
            $order->log('commerce.log.status_change', true, ['change' => $this->get('name'), 'new_status_name' => $newStatus->get('name'), 'old_status_name' => $oldStatus->get('name')]);

            // Fire an after change event
            $this->commerce->dispatcher->dispatch(
                Commerce::EVENT_ORDER_AFTER_STATUS_CHANGE,
                new \modmore\Commerce\Events\OrderStatus($order, $oldStatus, $newStatus, $this)
            );

            return true;
        }

        return false;
    }


    /**
     * Returns the source (/current) status for this status change.
     *
     * @return comStatus
     */
    public function getSourceStatus()
    {
        $target = $this->adapter->getObject('comStatus', $this->get('source'));
        if (!$target) {
            $target = $this->adapter->newObject('comStatus', array(
                'name' => 'Unknown status', // @todo i18n
                'color' => '#ff0000',
                'state' => comStatus::STATE_PROCESSING,
            ));
        }

        return $target;
    }

    /**
     * Returns the target status for this status change.
     *
     * @return comStatus
     */
    public function getTargetStatus()
    {
        $target = $this->adapter->getObject('comStatus', $this->get('target'));
        if (!$target) {
            $target = $this->adapter->newObject('comStatus', array(
                'name' => 'Unknown status', // @todo i18n
                'color' => '#ff0000',
                'state' => comStatus::STATE_PROCESSING,
            ));
        }

        return $target;
    }

    /**
     * Returns the available actions for this status change.
     *
     * @return comStatusChangeAction[]
     */
    public function getAvailableActions()
    {
        $c = $this->adapter->newQuery('comStatusChangeAction');
        $c->where([
            'status_change' => $this->get('id'),
        ]);
        $c->sortby('sortorder', 'ASC');

        return $this->adapter->getCollection('comStatusChangeAction', $c);
    }
}
