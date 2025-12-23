<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Frontend\Checkout\Process;
use modmore\Commerce\Frontend\Requirements\Requirement;
use modmore\Commerce\Frontend\Requirements\User;
use modmore\Commerce\Frontend\Response;

abstract class Step
{
    protected $commerce;
    protected $adapter;
    protected $requirements = [];
    /** @var Response  */
    protected $response;
    /**
     * An array of key => value placeholders to insert into the template. See setPlaceholder, setPlaceholders,
     * getPlaceholders and getPlaceholder.
     *
     * @var array
     */
    protected $placeholders = array();
    /** @var \comOrder */
    protected $order;
    /** @var Process */
    protected $checkout;
    protected $options;

    /**
     * Returns an array of Requirement instances that need to be met for the step to pass.
     *
     * @return Requirement[]
     */
    abstract protected function loadRequirements();
    abstract public function process(array $data = array());

    public function __construct(Process $process, array $options = array())
    {
        $this->checkout = $process;
        $this->commerce = $process->commerce;
        $this->adapter = $process->adapter;
        $this->response = $process->getResponse();
        $this->requirements = $this->loadRequirements();
        $this->options = $options;

        if (array_key_exists('requireUser', $options) && $options['requireUser'] === true) {
            $this->requirements[] = new User();
        }
    }

    public function getRequirements()
    {
        return $this->requirements;
    }

    public function meetsRequirements(\comOrder $order)
    {
        foreach ($this->requirements as $requirement) {
            if (!$requirement->isMet($order)) {
                return false;
            }
        }
        return true;
    }

    /**
     * @param \comOrder $order
     */
    public function setOrder(\comOrder $order)
    {
        $this->order = $order;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }

    public function setSharedPlaceholders()
    {
        $root = (int)$this->commerce->getOption('commerce.shop_resource');
        if ($root < 1) {
            $root = (int)$this->commerce->getOption('site_start', null, 1);
        }
        $this->setPlaceholder('shop_root_url', $this->adapter->makeResourceUrl($root));
        $this->setPlaceholder('response', $this->response->toArray());
        $this->setPlaceholder('order', $this->order->toArray());
        $this->setPlaceholder('items', $this->getItems());
        $this->setPlaceholder('tax_rates', $this->order->getTaxTotals());
        $this->setPlaceholder('steps', $this->checkout->getSteps());
        $this->setPlaceholder('currentKey', $this->checkout->currentKey);
        $this->setPlaceholder('commerce_mode', $this->commerce->getMode());

        if (($user = $this->adapter->getUser()) && $user->get('id') > 0) {
            $userArray = $user->get(['id', 'username']);
            if ($profile = $user->getOne('Profile')) {
                $userArray['profile'] = $profile->toArray();
            }
            $this->setPlaceholder('user', $userArray);
        }

        $orderFields = [];
        foreach ($this->order->getOrderFields() as $orderField) {
            $orderFields[$orderField->getName()] = $orderField->renderForCustomer();
        }
        $this->setPlaceholder('order_fields', $orderFields);

        if ($billingAddress = $this->order->getBillingAddress()) {
            $this->setPlaceholder('billing_address', $billingAddress->toArray());
        }
        if ($shippingAddress = $this->order->getShippingAddress()) {
            $this->setPlaceholder('shipping_address', $shippingAddress->toArray());
        }
        /**
         * @deprecated We don't have shipping methods directly on the orders anymore, replaced with shipments
         */
        if ($shippingMethod = $this->order->getShippingMethod()) {
            $this->setPlaceholder('shipping_method', $shippingMethod->toArray());
        }
        /**
         * @end deprecated
         */

        $shipments = $this->order->getShipments();
        $shipmentsPhs = [];
        foreach ($shipments as $shipment) {
            $ta = $shipment->toArray();
            $method = $shipment->getShippingMethod();
            $ta['method'] = $method ? $method->toArray() : ['name' => $this->adapter->lexicon('commerce.shipping')];
            $deliveryType = $shipment->getDeliveryType();
            $ta['delivery_type'] = $deliveryType ? $deliveryType->toArray() : false;
            $shipmentsPhs[] = $ta;
        }
        $this->setPlaceholder('shipments', $shipmentsPhs);

        $transactions = [];
        $orderTransactions = $this->order->getTransactions();
        foreach ($orderTransactions as $transaction) {
            if ($transaction->get('status') === \comTransaction::STATUS_COMPLETED) {
                $ta = $transaction->toArray();
                if ($method = $transaction->getMethod()) {
                    $ta['method'] = $method->toArray();
                }
                $transactions[] = $ta;
            }
        }
        $this->setPlaceholder('transactions', $transactions);


        $orderFields = [];
        $fields = $this->order->getOrderFields();
        foreach ($fields as $fld) {
            $rendered = $fld->renderForCustomer();
            if (!empty($rendered)) {
                $orderFields[$fld->getName()] = $rendered;
            }
        }
        $this->setPlaceholder('order_fields', $orderFields);
    }

    /**
     * Get a single placeholder
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getPlaceholder($key, $default = null)
    {
        if (isset($this->placeholders[$key]) && !empty($this->placeholders[$key])) {
            return $this->placeholders[$key];
        }
        return $default;
    }

    /**
     * Gets all placeholders that have been set.
     *
     * @return array
     */
    public function getPlaceholders()
    {
        return $this->placeholders;
    }

    /**
     * Sets a placeholder for use in the template.
     *
     * @param string $key
     * @param mixed $value
     */
    public function setPlaceholder(string $key, $value)
    {
        $this->placeholders[$key] = $value;
    }

    /**
     * Sets multiple placeholders for in the controller's template
     *
     * @param array $placeholders
     * @param bool $merge
     */
    public function setPlaceholders($placeholders, $merge = true)
    {
        if ($merge) {
            $this->placeholders = array_merge($this->placeholders, $placeholders);
        } else {
            $this->placeholders = $placeholders;
        }
    }

    public function getItems()
    {
        $items = $this->order->getItems(false);

        $outputItems = [];
        foreach ($items as $item) {
            $itemData = $item->toArray();
            if ($product = $item->getProduct()) {
                $productData = $product->toArray();
                $itemData['product'] = $productData;
            }
            $itemData['adjustments'] = [];
            foreach ($item->getPriceAdjustments('comOrderItemAdjustment') as $adjustment) {
                if ($adjustment->get('show_on_order')) {
                    $ta = $adjustment->toArray();
                    $ta['type'] = $adjustment instanceof \comOrderItemDiscountAdjustment ? 'discount' : 'extra';
                    $itemData['adjustments'][] = $ta;
                }
            }
            $outputItems[] = $itemData;
        }

        return $outputItems;
    }

    /**
     * Returns the Response object. Usually you'd get this from the Process class, but
     * you can use this method to get it if you're manually running a specific step.
     *
     * @return Response
     */
    public function getResponse()
    {
        return $this->response;
    }
}
