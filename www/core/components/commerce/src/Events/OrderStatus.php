<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

class OrderStatus extends Event
{
    /**
     * The affected order.
     *
     * @var \comOrder
     */
    protected $order;

    /**
     * The old status on the order. Depending on the specific dispatched event, this may be the current or the previous
     * status for the order.
     *
     * @var \comStatus
     */
    protected $oldStatus;

    /**
     * The new status the order is (about to be) set to. Depending on the specific dispatched event, this may be the
     * current or the previous status for the order.
     *
     * @var \comStatus
     */
    protected $newStatus;

    /**
     * The StatusChange object representing the action that will be taken. Order status changes need to be represented
     * in the order workflow, and this object is how that is managed.
     *
     * @var \comStatusChange
     */
    protected $statusChange;

    /**
     * OrderStatus constructor.
     * @param \comOrder $order
     * @param \comStatus $oldStatus
     * @param \comStatus $newStatus
     * @param \comStatusChange $statusChange
     */
    public function __construct(\comOrder $order, \comStatus $oldStatus, \comStatus $newStatus, \comStatusChange $statusChange)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->statusChange = $statusChange;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @return \comStatus
     */
    public function getOldStatus()
    {
        return $this->oldStatus;
    }

    /**
     * @return \comStatus
     */
    public function getNewStatus()
    {
        return $this->newStatus;
    }

    /**
     * @return \comStatusChange
     */
    public function getStatusChange()
    {
        return $this->statusChange;
    }
}
