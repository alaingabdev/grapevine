<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

class OrderState extends Event
{
    /**
     * The affected order.
     *
     * @var \comOrder
     */
    protected $order;

    /**
     * The old state (draft, processing, completed, cancelled)
     *
     * @var string
     */
    protected $oldState;

    /**
     * The new state for the order (draft, processing, completed, cancelled)
     *
     * @var \comStatus
     */
    protected $newState;

    /**
     * OrderStatus constructor.
     * @param \comOrder $order
     * @param string $oldState
     * @param string $newState
     */
    public function __construct(\comOrder $order, $oldState = 'draft', $newState = 'processing')
    {
        $this->order = $order;
        $this->oldState = $oldState;
        $this->newState = $newState;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @return string
     */
    public function getOldState()
    {
        return $this->oldState;
    }

    /**
     * @return string
     */
    public function getNewState()
    {
        return $this->newState;
    }
}
