<?php

namespace modmore\Commerce\Modules;

use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Dispatcher\EventDispatcher;

interface ModuleInterface
{
    /**
     * Creates the Module instance.
     *
     * @param \Commerce $commerce
     */
    public function __construct(\Commerce $commerce);

    /**
     * Return the name of the module. This should be a lexicon key which is automatically resolved.
     *
     * @return string
     */
    public function getName();

    /**
     * Return a 1-2 sentence long description about the module to summarise what it does. Include a link to the
     * documentation if available/necessary. This should be a lexicon key which is automatically resolved.
     *
     * @return string
     */
    public function getDescription();

    /**
     * Return the name or company of the author.
     *
     * @return string
     */
    public function getAuthor();

    /**
     * Initialise the module. Register to events on the EventDispatcher, load module-specific packages (via
     * $this->adapter->loadPackage), and do whatever initialisation you need to do when your module is enabled.
     *
     * This method is only called if the module is enabled in the current mode (test or live).
     *
     * @param EventDispatcher $dispatcher
     * @return void
     */
    public function initialize(EventDispatcher $dispatcher);

    /**
     * Returns an array of Field instances. These will be shown in the manager when a merchant edits your module,
     * so can be used to provide module configuration.
     *
     * The values for the defined values is available via $this->getConfig(key) where key matches the name of
     * the provided field.
     *
     * @param \comModule $module
     * @return Field[]
     */
    public function getModuleConfiguration(\comModule $module);

    /**
     * Make the module configuration available to the module implementation.
     *
     * @param array $config
     * @return void
     */
    public function setConfiguration(array $config);

    /**
     * Get a config value.
     *
     * @param string $key
     * @param null $default
     * @return mixed
     */
    public function getConfig($key, $default = null);
}
