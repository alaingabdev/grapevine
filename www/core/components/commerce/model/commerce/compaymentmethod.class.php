<?php

use modmore\Commerce\Gateways\BaseGateway;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;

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
class comPaymentMethod extends comSimpleObject
{
    use \modmore\Commerce\Traits\SoftDelete;

    /**
     * The relevant Gateway instance for this payment method, or false if the payment method does not exist.
     * Use $this->getGatewayInstance to read this value.
     *
     * @var BaseGateway|false
     */
    protected $instance = false;

    public static $translatableFields = ['name', 'description', 'email_note'];

    /**
     * Checks if a payment method is available for a specific order based on the standard availability constraints.
     *
     * Custom implementations may add additional checks.
     *
     * @param comOrder $order
     * @return bool
     */
    public function isAvailableForOrder(comOrder $order)
    {
        // Check if the method wasn't removed
        if ($this->get('removed')) {
            return false;
        }

        // Check if the method is enabled in the current mode
        if ($this->commerce->isTestMode()) {
            if (!$this->get('enabled_in_test')) {
                return false;
            }
        } else {
            if (!$this->get('enabled_in_live')) {
                return false;
            }
        }

        // Check if the context is allowed
        $contexts = $this->get('allowed_contexts');
        $contexts = array_filter(explode(',', $contexts));
        if ((count($contexts) > 0) && !in_array($order->get('context'), $contexts, true)) {
            return false;
        }

        // Check if the used shipping methods (on each of the shipments) are allowed to use this payment method
        $shippingMethods = $this->get('allowed_shipping_methods');
        if (!empty($shippingMethods)) {
            $shippingMethods = array_map('intval', array_map('trim', explode(',', $shippingMethods)));

            $shipments = $order->getShipments();
            foreach ($shipments as $shipment) {
                if (!in_array($shipment->get('method'), $shippingMethods, true)) {
                    return false;
                }
            }
        }

        // Check if this order is between the minimum and the maximum order total that is allowed for this method
        $orderTotal = $order->get('total') - $order->get('transaction');
        $minimumTotal = $this->get('minimum_order_total');
        $maximumTotal = $this->get('maximum_order_total');
        if ($minimumTotal > 0 && $orderTotal < $minimumTotal) {
            return false;
        }
        if ($maximumTotal > 0 && $orderTotal > $maximumTotal) {
            return false;
        }

        $totalItems = $order->get('total_quantity');
        $minimumItems = $this->get('minimum_order_items');
        $maximumItems = $this->get('maximum_order_items');
        if ($minimumItems > 0 && $totalItems < $minimumItems) {
            return false;
        }
        if ($maximumItems > 0 && $totalItems > $maximumItems) {
            return false;
        }

        return true;
    }

    /**
     * Get the price for an order. In this particular implementation, this reads the "price" database field
     * which is great for static prices.
     *
     * As the order is provided here, it is expected that extended shipping methods might inspect the order items
     * or consult external APIs to reach an order-specific shipping price.
     *
     * When implementing such methods, use the $order->getShippingAddress() and $order->getItems() methods.
     *
     * @param comOrder $order
     * @param int $orderTotal The total to use in calculating percentage fees, leave empty to grab the total_due from the order
     * @return mixed|string
     */
    public function getPrice(comOrder $order, $orderTotal = 0)
    {
        $price = $this->get('price');

        $percentage = (float)$this->get('price_percentage');
        if ($percentage !== 0.0) {
            $orderTotal = ($orderTotal > 0) ? $orderTotal : (int)$order->get('total_due');
            if ($orderTotal > 0) {
                $price += round($orderTotal * $percentage / 100);
            }
        }

        return $price;
    }

    /**
     * @return string
     */
    public function getEmailNote(): string
    {
        return $this->getTranslation('email_note') ?? '';
    }

    /**
     * @return false|GatewayInterface
     */
    public function getGatewayInstance()
    {
        if (!$this->instance) {
            $gateway = $this->get('gateway');
            if (class_exists($gateway)) {
                $this->instance = new $gateway($this->commerce, $this);
            } else {
                $this->adapter->log(1, 'Could not find class ' . $gateway . ' for payment method "' . $this->get('name') . '" (#' . $this->get('id') . ')');
                return false;
            }
        }
        return $this->instance;
    }

    /**
     * Creates a new comTransaction object with the relevant information from the Order. If no amount is specified,
     * it will create a transaction for the full due amount on the order.
     *
     * @param comOrder $order
     * @param int $amount
     * @return bool|comTransaction
     */
    public function initiateTransaction(comOrder $order, $amount = 0)
    {
        if ($amount === 0) {
            $amount = $order->get('total_due');
        }

        $fee = $this->getPrice($order, $amount);

        // Some gateways, like Stripe, may create a transaction early because they rely on webhook confirms
        $transaction = $this->adapter->getObject('comTransaction', [
            'test' => $this->commerce->isTestMode(),
            'order' => $order->get('id'),
            'status' => comTransaction::STATUS_NEW,
            'method' => $this->get('id'),
        ]);

        // For others, create it now
        if (!$transaction) {
            $transaction = $this->adapter->newObject('comTransaction');
            $transaction->fromArray([
                'test' => $this->commerce->isTestMode(),
                'order' => $order->get('id'),
                'status' => comTransaction::STATUS_NEW,
                'method' => $this->get('id'),
                'created_on' => time(),
            ]);
        }

        $transaction->fromArray([
            'amount' => $amount + $fee,
            'fee' => $fee,
        ]);
        $transaction->setMethod($this);

        if ($order->addTransaction($transaction)) {
            return $transaction;
        }
        return false;
    }
}
