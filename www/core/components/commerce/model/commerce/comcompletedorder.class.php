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
class comCompletedOrder extends comOrder
{
    public function markCancelled()
    {
        $class = $this->adapter->getOption('commerce.classes.new_order', null, 'comCartOrder', true);
        /**
         * @var comCartOrder $order
         */
        $order = $this->adapter->newObject($class);
        $order->fromOrder($this, true);
        if ($order->save()) {
            return $order;
        }
        return false;
    }
}
