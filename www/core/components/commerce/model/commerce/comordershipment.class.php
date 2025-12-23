<?php

use modmore\Commerce\Admin\Widgets\Form\Field;
use PhpUnitsOfMeasure\PhysicalQuantity\Mass;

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
class comOrderShipment extends comSimpleObject
{
    /** @var comDeliveryType|null */
    protected $_deliveryType;

    /** @var comOrder|null */
    protected $_order;

    /** @var comTaxGroup|null */
    protected $_taxGroup;

    /**
     * Calculate the totals for the shipment
     */
    public function calculate()
    {
        // These variables will hold our totals
        $totalProductQuantity = 0;
        $totalProductValue = 0;
        $totalProductValueExTax = 0;

        // For the weight, we either use what we already know, or we leave it unset for now and base it off the first item
        $totalWeight = false;
        $unit = $this->get('weight_unit');
        if (empty($unit)) {
            $unit = $this->adapter->getOption('commerce.default_weight_unit', null, 'kg', true);
        }

        // Loop over all the items in the cart to get the totals
        $items = $this->getItems();
//        if (count($items) === 0) {
//            $this->remove();
//            return;
//        }
        foreach ($items as $item) {
            $totalProductQuantity += $item->get('quantity');
            $totalProductValue += $item->get('total');
            $totalProductValueExTax += $item->get('total_ex_tax');

            // Get the product to calculate the total weight
            if ($product = $item->getProduct()) {
                if ($productWeight = $product->getWeight()) {
                    $quantity = $item->get('quantity');
                    $i = 0;
                    while ($i < $quantity) {
                        // If we didn't already have a unit for the shipment, we now use this one.
                        if (!$totalWeight) {
                            $unit = $product->get('weight_unit');
                            $totalWeight = new Mass(0, $unit);
                        }

                        // And update the total weight for each quantity.
                        if ($productWeight instanceof Mass) {
                            $totalWeight = $totalWeight->add($productWeight);
                        }
                        $i++;
                    }
                }
            }
        }

        // Update the object
        $this->set('product_quantity', $totalProductQuantity);
        $this->set('product_value', $totalProductValue);
        $this->set('product_value_ex_tax', $totalProductValueExTax);
        $this->set('weight', $totalWeight ? number_format($totalWeight->toUnit($unit), 3, '.', '') : '0.000');
        $this->set('weight_unit', $unit);

        // Get the shipping method fee
        if ($method = $this->getShippingMethod()) {
            $fee = $method->getPriceForShipment($this);
            $this->set('fee', $fee);
            $this->calculateTaxes();
        }

        $this->save();
    }

    public function calculateTaxes()
    {
        // Get and set some basic values on the shipment
        $fee = $this->get('fee');
        $this->set('is_inclusive', !$this->commerce->isTaxExclusive());
        $this->set('tax_group', 0);
        $this->set('tax_rate', 0);
        $this->set('tax_percentage', 0.00);
        $this->set('fee_ex_tax', $fee);
        $this->set('tax_amount', 0);
        $this->set('fee_incl_tax', $fee);

        /** @var comTaxGroup $taxGroup */
        $taxGroup = $this->getTaxGroup();
        if (!$taxGroup) {
            $this->adapter->log(2, 'No tax group available for shipment ' . $this->get('id') . ' to calculate taxes');
            return;
        }

        $order = $this->getOrder();
        if (!$order) {
            $this->adapter->log(2, 'No order assigned to shipment ' . $this->get('id') . ' to calculate taxes for');
            return;
        }

        $rule = $taxGroup->findApplicableRule($order);
        if (!$rule) {
            $this->adapter->log(2, 'No applicable tax rule found for shipment ' . $this->get('id'));
            return;
        }

        $rateProvider = $rule->getRateProvider();
        if (!$rateProvider) {
            $this->adapter->log(2, 'Tax rate provider not found for rule ' . $rule->get('id') . ' for shipment ' . $this->get('id'));
            return;
        }

        $rateProvider->setOrder($order);
        $rateProvider->setShipment($this);
        if ($order->hasAddress()) {
            $rateProvider->setAddress($order->getBillingAddress());
        } else {
            $rateProvider->setAddress($order->getExpectedAddress());
        }
        $rates = $rateProvider->determine();

        if (count($rates) < 1) {
            $this->adapter->log(2, 'Tax rate provider returned no applicable rates for rule ' . $rule->get('id') . ' for shipment ' . $this->get('id'));
            return;
        }

        // For shipments we only support one rate
        $rate = reset($rates);

        $percentage = $rate->get('percentage');
        $this->set('tax_rate', $rate->get('id'));
        $this->set('tax_percentage', $percentage);

        // Handle prices exclusive of taxes, where a €5 shipping fee with 20% tax totals €5 + €1 tax = €6 total
        if ($this->commerce->isTaxExclusive()) {
            $this->set('fee_ex_tax', $fee);
            $taxAmount = round($fee / 100 * $percentage);
            $this->set('tax_amount', $taxAmount);
            $this->set('fee_incl_tax', round($fee + $taxAmount));
        }
        // Handle prices inclusive of taxes, where a €5 shipping fee with 20% tax totals €4,16 + €0,83 tax = €5 total
        else {
            $this->set('fee_incl_tax', $fee);
            $taxAmount = round(($fee / (100 + $percentage)) * $percentage);
            $this->set('tax_amount', $taxAmount);
            $this->set('fee_ex_tax', $fee - $taxAmount);
        }
    }

    /**
     * @return comOrderItem[]
     */
    public function getItems()
    {
        $order = $this->getOrder();
        $items = $order instanceof comOrder ? $order->getItems() : [];
        return array_filter($items, function ($item) {
            if ($item instanceof comOrderItem) {
                return $item->get('shipment') === $this->get('id');
            }
            return false;
        });
    }

    /**
     * @return Mass
     */
    public function getWeight()
    {
        $unit = $this->get('weight_unit');
        $weight = $this->get('weight');
        return new Mass($weight, $unit);
    }

    /**
     * @param bool $activeOnly
     * @return comShippingMethod|null
     */
    public function getShippingMethod($activeOnly = true)
    {
        $methodId = $this->get('method');
        if ($methodId > 0) {
            $c = [
                'id' => $methodId,
            ];
            if ($activeOnly) {
                $c['removed'] = false;
            }
            return $this->adapter->getObject('comShippingMethod', $c);
        }
        return null;
    }

    /**
     * Gets available shipping methods for this order shipment
     *
     * @return comShippingMethod[]
     */
    public function getAvailableShippingMethods()
    {
        $options = [];
        /** @var \comShippingMethod[] $methods */
        $c = $this->adapter->newQuery('comShippingMethod');
        $c->where([
            'delivery_type' => $this->get('delivery_type'),
        ]);
        $c->sortby('sortorder', 'ASC');
        $c->sortby('name', 'ASC');
        $methods = $this->adapter->getCollection('comShippingMethod', $c); //@todo cache this, wont change often

        foreach ($methods as $method) {
            if ($method->isAvailableForShipment($this)) {
                $options[] = $method;
            }
        }

        return $options;
    }

    /**
     * Set the order for the shipment, which also supports session orders
     *
     * @param comOrder $order
     */
    public function setOrder(comOrder $order)
    {
        $orderId = $order->get('id');
        if ($orderId > 0 && $orderId !== $this->get('order')) {
            $this->set('order', $orderId);
        }
        $this->_order = $order;
    }

    /**
     * @return comOrder|null
     */
    public function getOrder()
    {
        if ($this->_order) {
            return $this->_order;
        }
        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'id' => $this->get('order'),
        ]);
        $this->_order = $this->adapter->getObject('comOrder', $c);
        return $this->_order;
    }

    /**
     * Choose the provided shipping method for this shipment
     *
     * @param comShippingMethod $method
     * @param array $data User input from shipment_details[shipment_id][..] - not specifically filtered
     * @return true|string|void Return true or void for success, a string (lexicon key) for an error
     */
    public function setShippingMethod(comShippingMethod $method, array $data = [])
    {
        $this->set('method', $method->get('id'));
        $this->set('fee', 0); // Reset the fee so it doesn't affect anything

        // Allow the shipping method to receive the data and process things accordingly
        $success = $method->setShippingInformation($this->getOrder(), $this, $data);

        // Recalculate the totals and the fee
        $this->calculate();

        return $success;
    }

    public function getDeliveryType()
    {
        if ($this->_deliveryType) {
            return $this->_deliveryType;
        }
        $id = $this->get('delivery_type');
        $this->_deliveryType = $this->adapter->getObject('comDeliveryType', [
            'id' => $id,
        ]);
        return $this->_deliveryType;
    }

    /**
     * @return bool|comTaxGroup
     */
    public function getTaxGroup()
    {
        if ($this->_taxGroup) {
            return $this->_taxGroup;
        }
        $groupId = $this->get('tax_group');
        if ($groupId < 1) {
            $deliveryType = $this->getDeliveryType();
            if ($deliveryType instanceof comDeliveryType) {
                $groupId = $deliveryType->get('tax_group');
            }
        }
        if ($groupId < 1) {
            $groupId = (int)$this->commerce->getOption('commerce.default_tax_group');
        }

        /** @var comTaxGroup*/
        $this->_taxGroup = $this->adapter->getObject('comTaxGroup', ['id' => $groupId]);
        if (!$this->_taxGroup) {
            return false;
        }

        $this->set('tax_group', $this->_taxGroup->get('id'));
        if (!$this->isNew()) {
            $this->save();
        }
        return $this->_taxGroup;
    }

    public function toArray($keyPrefix = '', $rawValues = false, $excludeLazy = false, $includeRelated = false)
    {
        // First we let comSimpleObject/xPDOObject.toArray do the hard work, parsing through all the values.
        $array = parent::toArray($keyPrefix, $rawValues, $excludeLazy, $includeRelated);
        if (!$rawValues) {
            $array['weight_formatted'] = (string)$this->getWeight();
            $array['tracking_url'] = $this->getTrackingURL();
        }
        return $array;
    }

    /**
     * Define fields that should be added to the Delivery Type update form when it uses this
     * order shipment type.
     *
     * As delivery types are "containers" for different product types, this could be configure
     * a custom order shipment integration based on the product type.
     *
     * @param Commerce $commerce
     * @param comDeliveryType $deliveryType
     * @return Field[]
     */
    public static function getFieldsForDeliveryType(Commerce $commerce, comDeliveryType $deliveryType)
    {
        return [];
    }

    /**
     * Defines extra fields to be added to the Shipping Method update form when using this shipment type.
     *
     * @param Commerce $commerce
     * @param comShippingMethod $shippingMethod
     * @param comDeliveryType $deliveryType
     * @return Field[]
     */
    public static function getFieldsForShippingMethod(Commerce $commerce, comShippingMethod $shippingMethod, comDeliveryType $deliveryType): array
    {
        return [];
    }

    /**
     * Defines extra per-product fields that can be entered for products assigned to a delivery
     * type that uses this order shipment type.
     *
     * As an example, take an order shipment type that sends ebooks to customers via email. This
     * shipment type would need to know what file(s) to send, which is a per-product configuration.
     *
     * @param Commerce $commerce
     * @param comProduct $product
     * @param comDeliveryType $deliveryType
     * @return Field[]
     */
    public static function getFieldsForProduct(Commerce $commerce, comProduct $product, comDeliveryType $deliveryType)
    {
        return [];
    }

    /**
     * Defines actions on this shipment which will be added to the actions menu when viewing
     * shipments for a specific order.
     *
     * Note: when linking to non-core dashboard pages, these need to be registered with the
     * generator by a module.
     *
     * @return array
     */
    public function getShipmentActions()
    {
        return [];
    }

    /**
     * Return an array of arrays with keys "label" and "value" to add to the order items grid in the shipment column.
     *
     * This should only be the most important at-a-glance information - consider making all values available via
     * getModelFields() in the modal or a custom shipment action.
     *
     * @return array[]
     */
    public function getShipmentDetails(): array
    {
        return [];
    }

    /**
     * Return a fully-qualified tracking URL for the shipment, if available. Return an empty string if not available.
     *
     * @return string
     */
    public function getTrackingURL(): string
    {
        return '';
    }

    /**
     * Executed when an order is marked as processing (from the cart), allowing order shipment types
     * to process actions.
     *
     * IMPORTANT: this method may be executed during a visitor request. Don't execute slow processes
     * synchronously in this method, considering scheduling those asynchronously.
     *
     * @return bool
     */
    public function onOrderStateProcessing()
    {
        return true;
    }
}
