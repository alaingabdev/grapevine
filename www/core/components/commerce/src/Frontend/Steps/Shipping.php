<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Frontend\Requirements\Address as AddressReq;
use modmore\Commerce\Frontend\Requirements\ConceptOrder;
use modmore\Commerce\Frontend\Requirements\UserOrGuest;

class Shipping extends Step
{
    protected function loadRequirements()
    {
        return [
            new ConceptOrder(),
            new UserOrGuest(),
            new AddressReq(),
        ];
    }

    public function process(array $data = array())
    {
        $refresh = false;
        $shipments = $this->order->getShipments();
        if (array_key_exists('set_shipping_method', $data) && array_key_exists('shipments', $data) && is_array($data['shipments'])) {
            foreach ($shipments as $shipment) {
                $shipmentId = $shipment->get('id');
                if (array_key_exists($shipmentId, $data['shipments'])) {
                    $methodId = (int)$data['shipments'][$shipmentId];
                    /** @var \comShippingMethod $method */
                    $method = $this->adapter->getObject('comShippingMethod', $methodId);

                    if ($method && $method->isAvailableForShipment($shipment)) {
                        $this->order->log('commerce.log.shipping_method_added', false, ['id' => $method->get('id'), 'name' => $method->get('name')]);

                        $shipmentDetails = (array_key_exists('shipment_details', $data)
                            && array_key_exists($shipmentId, $data['shipment_details'])
                            && is_array($data['shipment_details'][$shipmentId])
                        ) ? $data['shipment_details'][$shipmentId] : [];

                        $result = $shipment->setShippingMethod($method, $shipmentDetails);
                        if (!empty($result) && $result !== true) {
                            $this->response->addError($result);
                        }

                        $refresh = true;
                    }
                }
            }
            if (!$this->response->hasErrors()) {
                $this->response->setRedirect($this->checkout->getStepLink());
            }
        }

        $shipmentPhs = [];
        foreach ($shipments as $shipment) {
            $deliveryTypeId = $shipment->get('delivery_type');
            $ta = $shipment->toArray();
            $methods = $this->getShippingMethods($shipment);

            if (count($methods) === 1 && $shipment->get('method') < 1) {
                $method = $this->adapter->getObject('comShippingMethod', ['id' => $methods[0]['id']]);
                if ($method instanceof \comShippingMethod) {
                    $shipment->setShippingMethod($method, []);
                }
                $refresh = true;
            }
            $ta['shipping_methods'] = $methods;
            $deliveryType = $this->adapter->getObject('comDeliveryType', [
                'id' => $deliveryTypeId,
                'removed' => false,
            ]);
            $ta['delivery_type'] = $deliveryType ? $deliveryType->toArray() : [];
            $ta['items'] = [];
            foreach ($shipment->getItems() as $item) {
                $ta['items'][] = $item->toArray();
            }
            $shipmentPhs[] = $ta;
        }

        if ($refresh) {
            $this->order->calculate();
            $this->response->setRedirect($this->checkout->getStepLink());
        }

        $this->setPlaceholder('set_shipments', $shipmentPhs);
//        $this->setPlaceholder('shipping_methods', $this->getShippingMethods());

        // Output the result
        $this->checkout->output($this, 'frontend/checkout/shipping-method.twig');
    }

    /**
     * Fetches shipping methods and returns only those that are available for this order, including showing
     * the proper prices.
     *
     * @param \comOrderShipment $shipment
     * @return array
     */
    public function getShippingMethods(\comOrderShipment $shipment)
    {
        $output = [];
        $methods = $shipment->getAvailableShippingMethods();
        foreach ($methods as $method) {
            $methodOutput = $method->toArray();
            $methodOutput['name'] = $this->adapter->lexicon($methodOutput['name']) ?: $methodOutput['name'];
            $methodOutput['description'] = $this->adapter->lexicon($methodOutput['description']) ?: $methodOutput['description'];

            // Calculate the order total without previously applied shipping method (if any)
            $orderTotal = $this->order->get('total');
            $shipping = $this->order->get('shipping');
            $orderTotal -= $shipping;

            // Get the price and total when choosing this shipping method
            $methodOutput['price'] = $method->getPriceForShipment($shipment);
            $methodOutput['price_formatted'] = $method->formatValue($methodOutput['price'], 'financial');
            $methodOutput['total'] = $orderTotal + $methodOutput['price'];
            $methodOutput['total_formatted'] = $method->formatValue($methodOutput['total'], 'financial');
            try {
                $methodOutput['gateway_form'] = $method->getShippingForm($this->order, $shipment);
            } catch (ViewException $e) {
                $this->adapter->log(1, 'Can\'t show Shipping Method ' . $method->get('id') . ' due to ViewException in getShippingForm: ' . $e->getMessage());
                continue;
            }

            $output[] = $methodOutput;
        }
        return $output;
    }
}
