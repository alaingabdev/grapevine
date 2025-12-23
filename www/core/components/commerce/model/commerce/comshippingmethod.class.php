<?php

use modmore\Commerce\Services\Countries;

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
class comShippingMethod extends comSimpleObject
{
    use \modmore\Commerce\Traits\SoftDelete;

    /** @var array */
    public static $translatableFields = ['name', 'description', 'email_note'];

    /**
     * Checks if a shipping method is available for a specific order. In this particular implementation it checks
     * if the order meets the minimum total required for the shipping method, if they're both test or not test mode,
     * and if the shipping method is active and has not been soft removed.
     *
     * The order is available it is assumed that extended shipping methods will may contain more complex rules (e.g.
     * a shipping method limited to certain count(r)ies).
     *
     * The $order->getShippingAddress() and $order->getItems() methods might be useful for derivatives.
     *
     * @param comOrder $order
     * @return bool
     * @deprecated Shipping methods are assigned to order shipments. Use isAvailableForShipment instead. isAvailableForOrder will be removed before 1.0.
     */
    public function isAvailableForOrder(comOrder $order)
    {
        $shipments = $order->getShipments();
        foreach ($shipments as $shipment) {
            if (!$this->isAvailableForShipment($shipment)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if the shipping method is available for an order/shipment.
     *
     * @param comOrderShipment $shipment
     * @return bool
     */
    public function isAvailableForShipment(comOrderShipment $shipment)
    {
        $order = $shipment->getOrder();
        if (!$order) {
            return false;
        }

        // Make sure the method wasn't removed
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

        // Check if this _order_ is between the minimum and the maximum order total that is allowed for this method
        $totalField = $this->adapter->getOption('commerce.shipping_total_field', null, 'total');
        $orderTotal = $order->get($totalField) - $order->get('shipping');
        $minimumTotal = $this->get('minimum_order_total');
        $maximumTotal = $this->get('maximum_order_total');
        if ($minimumTotal > 0 && $orderTotal < $minimumTotal) {
            return false;
        }
        if ($maximumTotal > 0 && $orderTotal > $maximumTotal) {
            return false;
        }

        // Check the available countries with the shipping country
        $countries = trim($this->get('countries'));
        if (!empty($countries)) {
            $address = $order->getShippingAddress();
            if (!$address) {
                $address = $order->getExpectedAddress();
            }
            $country = $address->get('country');
            if (!Countries::isAcceptedCountry($country, $countries)) {
                return false;
            }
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
     * @return string
     */
    public function getEmailNote(): string
    {
        return $this->getTranslation('email_note') ?? '';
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
     * @param int $orderTotal IGNORED.
     * @return int
     * @deprecated Get pricing per shipment with $this->getPriceForShipment. getPrice will be removed before 1.0.
     */
    public function getPrice(comOrder $order, $orderTotal = 0)
    {
        $price = 0;
        $shipments = $order->getShipments();
        foreach ($shipments as $shipment) {
            $price += $this->getPriceForShipment($shipment);
        }

        return $price;
    }

    /**
     * Gets the shipping price for an order shipment.
     *
     * @param comOrderShipment $shipment
     * @return int
     */
    public function getPriceForShipment(comOrderShipment $shipment)
    {
        $order = $shipment->getOrder();
        if (!$order) {
            return 0;
        }

        $price = $this->get('price');
        $percentage = $this->get('price_percentage');

        $field = $this->commerce->getOption('commerce.shipment_total_field', null, 'product_value_ex_tax');
        $shipmentTotalEx = $shipment->get($field);
        if ($percentage > 0 && $shipmentTotalEx > 0) {
            $price += round($shipmentTotalEx * $percentage / 100);
        }

        return $price;
    }

    /**
     * The getShippingForm method can be used by shipping methods to add additional markup and scripting
     * to the checkout form. This is injected inline in the shipping methods, so should be taken care off to not
     * block the page rendering (especially in the case of external js libraries) and should be as library agnostic
     * as reasonably possible.
     *
     * Any input fields should use a name of "shipping
     *
     * TODO add example of use
     *
     * @param comOrder $order
     * @param comOrderShipment $shipment
     * @throws \modmore\Commerce\Exceptions\ViewException
     * @return string
     */
    public function getShippingForm(comOrder $order, comOrderShipment $shipment): string
    {
        return '';
    }

    /**
     * Validate and set information for the chosen shipping method.
     *
     * Return either true, if all went well, or a string (representing a lexicon key) if the shipping method data
     * failed validation.
     *
     * @param comOrder $order
     * @param comOrderShipment $shipment
     * @param array $data
     * @return bool|string
     */
    public function setShippingInformation(comOrder $order, comOrderShipment $shipment, array $data)
    {
        return true;
    }
}
