<?php

namespace modmore\Commerce\Modules;

abstract class BaseModule implements ModuleInterface
{
    /** @var \Commerce $commerce */
    protected $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface */
    protected $adapter;
    protected $config = array();

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    public function getModuleConfiguration(\comModule $module)
    {
        return [];
    }

    public function setConfiguration(array $config)
    {
        $this->config = $config;
    }

    public function getConfig($key, $default = null)
    {
        if (array_key_exists($key, $this->config)) {
            return $this->config[$key];
        }
        return $default;
    }
}
