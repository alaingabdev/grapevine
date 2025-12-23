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
class comCartOrder extends comOrder
{
    /**
     * Used to create a new Order based on another order. This will copy items and stuff into the new order.
     *
     * When passing $credit=true, this will create an opposite/negative order. That can be used to process refunds.
     *
     * @todo Also copy across address details and other potentially available information
     *
     * @param comOrder $order
     * @param bool $credit When set to true, the new order will be a credit (opposite) order. Useful for refunds.
     */
    public function fromOrder(comOrder $order, $credit = false)
    {
        $this->set('subtotal', $order->get('subtotal'));
        $this->set('total_tax', $order->get('total_tax'));
        $this->set('total_shipping', $order->get('total_shipping'));
        $this->set('total', $order->get('total'));

        $orderItemClass = $this->adapter->getOption('commerce.classes.order_item', null, 'comOrderItem');
        $oldOrderItems = $order->getItems(false, false);
        foreach ($oldOrderItems as $oldOrderItem) {
            /**
             * @var comOrderItem $oldOrderItem
             * @var comOrderItem $newOrderItem
             */
            $newOrderItem = $this->adapter->newObject($orderItemClass);
            $values = $oldOrderItem->toArray('', true);
            unset($values['class_key'], $values['id'], $values['order']);

            // If we're creating a credit order, we just reverse the sign on the quantity.
            // The comOrderItem object will calculate the updated totals automatically.
            if ($credit) {
                $values['quantity'] = -$values['quantity'];
            }

            $newOrderItem->fromArray($values);
            $this->addItem($newOrderItem);
        }
    }

    /**
     * Used to set the Cart order into the next phase, which is processing.
     * This is only possible if the order contains at least one item.
     *
     * @return comOrder|comProcessingOrder
     */
    public function markProcessing()
    {
        $items = $this->getItems();
        if (count($items) > 0) {
            $class = $this->adapter->getOption('commerce.classes.processing_order', null, 'comProcessingOrder');
            $this->set('class_key', $class);
            $this->set('received_on', time());
            $this->setReference();

            if ($this->save()) {
                $this->log('commerce.log.order_processing', true);

                // Fire a status change event specific to going from cart to processing
                $this->commerce->dispatcher->dispatch(Commerce::EVENT_STATE_CART_TO_PROCESSING, new \modmore\Commerce\Events\OrderState($this, comOrder::STATE_CART, comOrder::STATE_PROCESSING));

                /** @var comProcessingOrder $newObject */
                $newObject = $this->adapter->getObject($class, $this->get('id'));
                $shipments = $newObject->getShipments();
                foreach ($shipments as $shipment) {
                    $shipment->onOrderStateProcessing();
                }

                return $newObject;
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
            $this->commerce->dispatcher->dispatch(Commerce::EVENT_STATE_CART_TO_CANCELLED, new \modmore\Commerce\Events\OrderState($this, comOrder::STATE_CART, comOrder::STATE_CANCELLED));

            return $this->adapter->getObject($class, $this->get('id'));
        }
        return $this;
    }
}
