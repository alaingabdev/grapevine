<?php

namespace modmore\Commerce\Events\Admin;

/**
 * The OrderActions event is used for the list of actions in the full order view and order grid actions dropdown.
 *
 * @package modmore\Commerce\Events
 */
class OrderActions extends Actions
{
    protected $order;

    public function __construct(array $actions, \comOrder $order)
    {
        $this->actions = $actions;
        $this->order = $order;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }
}
