<?php

namespace modmore\Commerce\Taxes;

abstract class RateProvider implements RateProviderInterface
{
    /** @var \Commerce  */
    protected $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface|\modmore\Commerce\Adapter\Revolution  */
    protected $adapter;
    /** @var \comOrder */
    protected $order;
    /** @var \comOrderItem */
    protected $item;
    /** @var \comOrderAddress */
    protected $address;
    /** @var array */
    protected $options = [];
    /**
     * @var \comOrderShipment
     */
    protected $shipment;
    /**
     * @var \comTaxRule
     */
    protected $rule;

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    /**
     * Returns key => value pairs for registered rate providers, where the key is the class name, and value is the name.
     *
     * @param \Commerce $commerce
     * @return array
     */
    public static function getAvailableProviders(\Commerce $commerce)
    {
        $providers = [
            Manual::class => $commerce->adapter->lexicon('commerce.rate_provider.manual'),
        ];
        /** @var \modmore\Commerce\Events\RateProvider $event */
        $event = $commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_GET_RATE_PROVIDERS, new \modmore\Commerce\Events\RateProvider());
        $providers = array_merge($providers, $event->getProviders());
        asort($providers);
        return $providers;
    }

    public function setOrder(\comOrder $order)
    {
        $this->order = $order;
        return $this;
    }

    public function setItem(\comOrderItem $item)
    {
        $this->item = $item;
        return $this;
    }

    public function setShipment(\comOrderShipment $shipment)
    {
        $this->shipment = $shipment;
        return $this;
    }

    public function setAddress(\comOrderAddress $address)
    {
        $this->address = $address;
        return $this;
    }

    public function setOptions(array $options, $merge = true)
    {
        $this->options = $merge ? array_merge($this->options, $options) : $options;
        return $this;
    }

    /**
     * @return \comTaxRate[]
     */
    abstract public function determine();

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getOption($key, $default = null)
    {
        if (array_key_exists($key, $this->options)) {
            return $this->options[$key];
        }
        return $default;
    }

    public function getModelFields(\comTaxRule $rule)
    {
        return [];
    }

    public function setRule(\comTaxRule $rule): void
    {
        $this->rule = $rule;
    }
}
