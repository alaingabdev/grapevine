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
class comProcessingOrder extends comOrder
{
    /**
     * @return comOrder|comCompletedOrder
     */
    public function markComplete()
    {
        if ($this->isPaid()) {
            $class = $this->adapter->getOption('commerce.classes.completed_order', null, 'comCompletedOrder');
            $this->set('class_key', $class);
            if ($this->save()) {
                $this->log('commerce.log.order_completed', false);

                // Fire a status change event specific to going from processing to completed
                $this->commerce->dispatcher->dispatch(Commerce::EVENT_STATE_PROCESSING_TO_COMPLETED, new \modmore\Commerce\Events\OrderState($this, comOrder::STATE_PROCESSING, comOrder::STATE_COMPLETED));

                return $this->adapter->getObject($class, $this->get('id'));
            }
        }
        return $this;
    }

    /**
     * @return comOrder|comCancelledOrder
     */
    public function markCancelled()
    {
        $class = $this->adapter->getOption('commerce.classes.cancelled_order', null, 'comCancelledOrder');
        $this->set('class_key', $class);
        if ($this->save()) {
            $this->log('commerce.log.order_cancelled', false);

            // Fire a status change event specific to going from cart to cancelled
            $this->commerce->dispatcher->dispatch(Commerce::EVENT_STATE_PROCESSING_TO_CANCELLED, new \modmore\Commerce\Events\OrderState($this, comOrder::STATE_PROCESSING, comOrder::STATE_CANCELLED));

            return $this->adapter->getObject($class, $this->get('id'));
        }
        return $this;
    }
}
