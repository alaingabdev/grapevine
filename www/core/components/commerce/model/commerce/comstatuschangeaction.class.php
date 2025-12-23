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
class comStatusChangeAction extends comSimpleObject
{
    /**
     * Execute this status change action.
     *
     * Okay, so this may not be the best example of an order change action. I admit. But that's because specific
     * logic for the actions should be in specific derivative classes, like comStatusChangeActionEvent.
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
        return true;
    }
}
