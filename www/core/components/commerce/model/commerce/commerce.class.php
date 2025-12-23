<?php

$loaderPath = dirname(dirname(__DIR__)) . '/vendor/autoload.php';
if (!file_exists($loaderPath)) {
    throw new Exception('Could not load autoloader, file does not exist at ' . $loaderPath
        . '. Are dependencies properly installed?');
}
// Setting the loader to a global allows us to store a reference to it in the service class.
global $_commerceAutoloader;
$_commerceAutoloader = require $loaderPath;

// Omnipay 2 > 3 upgrade and renamed classes (BC to be removed in 1.6)
class_alias(\modmore\Commerce\Gateways\Omnipay\OmnipayGateway::class, \modmore\Commerce\Gateways\Omnipay2\Omnipay2Gateway::class);
class_alias(\modmore\Commerce\Gateways\Omnipay\Transaction::class, \modmore\Commerce\Gateways\Omnipay2\Transaction::class);
class_alias(\modmore\Commerce\Gateways\Omnipay\RedirectTransaction::class, \modmore\Commerce\Gateways\Omnipay2\RedirectTransaction::class);

use Carbon\Carbon;
use CommerceGuys\Addressing\Address;
use CommerceGuys\Addressing\AddressFormat\AddressFormatRepository;
use CommerceGuys\Addressing\Country\CountryRepository;
use CommerceGuys\Addressing\Formatter\DefaultFormatter;
use CommerceGuys\Addressing\Subdivision\SubdivisionRepository;
use modmore\Alpacka\Alpacka;
use modmore\Commerce\Adapter\Revolution;
use modmore\Commerce\Events\PDFWriter;
use modmore\Commerce\Modules\ModuleInterface;
use modmore\Commerce\PDF\Writer\WriterInterface;
use modmore\Commerce\Services\I18n;
use modmore\Commerce\Services\Scheduler\Interval;
use modmore\Commerce\Services\Scheduler\Scheduler;
use modmore\Commerce\Services\Scheduler\Interfaces\SchedulerInterface;
use modmore\Commerce\Services\Countries;
use modmore\Commerce\Services\Csrf;
use modmore\Commerce\View\TwigView;
use modmore\Commerce\View\ViewInterface;
use modmore\Commerce\Dispatcher\EventDispatcher;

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
class Commerce extends Alpacka
{
    public const EVENT_ADDRESS_VALIDATE = 'core.address.validate';

    // State change events
    public const EVENT_STATE_CART_TO_PROCESSING = 'core.order-state.cart_to_processing';
    public const EVENT_STATE_CART_TO_CANCELLED = 'core.order-state.cart_to_cancelled';
    public const EVENT_STATE_PROCESSING_TO_COMPLETED = 'core.order-state.processing_to_completed';
    public const EVENT_STATE_PROCESSING_TO_CANCELLED = 'core.order-state.processing_to_cancelled';
    // Order related
    public const EVENT_ORDER_BEFORE_CALCULATE = 'core.order.before_calculate';
    public const EVENT_ORDER_AFTER_CALCULATE = 'core.order.after_calculate';
    public const EVENT_ORDER_BEFORE_STATUS_CHANGE = 'core.order.before_status_change';
    public const EVENT_ORDER_AFTER_STATUS_CHANGE = 'core.order.after_status_change';
    public const EVENT_ORDER_ADDRESS_ADDED = 'core.order.address_added';
    public const EVENT_ORDER_PLACEHOLDERS = 'core.order.placeholders';
    public const EVENT_ORDER_MESSAGE_PLACEHOLDERS = 'core.order.message_placeholders';
    // Order item related
    public const EVENT_ORDERITEM_BEFORE_ADD = 'core.order-item.before_add';
    public const EVENT_ORDERITEM_ADDED = 'core.order-item.added';
    public const EVENT_ORDERITEM_UPDATED = 'core.order-item.updated';
    public const EVENT_ORDERITEM_REMOVED = 'core.order-item.removed';
    public const EVENT_ORDERITEM_BEFORE_CALCULATE = 'core.order-item.before_calculate';
    public const EVENT_ORDERITEM_AFTER_CALCULATE = 'core.order-item.after_calculate';
    // Product related
    public const EVENT_PRODUCT_CREATED = 'core.product.created';
    public const EVENT_PRODUCT_BEFORE_UPDATE = 'core.product.before_update';
    public const EVENT_PRODUCT_AFTER_UPDATE = 'core.product.after_update';
    public const EVENT_PRODUCT_REMOVED = 'core.product.removed';
    // Transactions (added v1.1)
    public const EVENT_TRANSACTION_CREATED = 'core.transaction.created';
    public const EVENT_TRANSACTION_CANCELLED = 'core.transaction.cancelled';
    public const EVENT_TRANSACTION_AUTHORIZED = 'core.transaction.authorized';
    public const EVENT_TRANSACTION_PROCESSING = 'core.transaction.processing';
    public const EVENT_TRANSACTION_FAILED = 'core.transaction.failed';
    public const EVENT_TRANSACTION_COMPLETED = 'core.transaction.completed';
    // Back-end dashboard related
    public const EVENT_DASHBOARD_INIT_GENERATOR = 'core.generator.init';
    public const EVENT_DASHBOARD_GET_MENU = 'core.dashboard.get_menu';
    public const EVENT_DASHBOARD_PAGE_BEFORE_GENERATE = 'core.dashboard.page.before_generate';
    public const EVENT_DASHBOARD_CHECKLIST_GET_CHECKS = 'core.dashboard.checklist.get_checks';
    public const EVENT_DASHBOARD_REPORTS_GET_REPORTS = 'core.dashboard.reports.get_reports';
    public const EVENT_DASHBOARD_GET_RATE_PROVIDERS = 'core.dashboard.taxes.get_rate_providers';
    public const EVENT_DASHBOARD_GET_PRICE_TYPES = 'core.dashboard.pricing.get_price_types';
    public const EVENT_DASHBOARD_ORDER_ACTIONS = 'core.order.get_actions';
    public const EVENT_DASHBOARD_ORDER_ITEM_DETAIL = 'core.order.item_detail';
    public const EVENT_DASHBOARD_ORDERSHIPMENT_ACTIONS = 'core.ordershipments.actions';
    public const EVENT_DASHBOARD_TRANSACTION_ACTIONS = 'core.transactions.actions';
    public const EVENT_DASHBOARD_LOAD_ABOUT = 'core.dashboard.about';
    // Front-end
    public const EVENT_ITEM_ADDED_TO_CART = 'core.checkout.item_added';
    public const EVENT_CHECKOUT_BEFORE_STEP = 'core.checkout.before_step';
    public const EVENT_CHECKOUT_AFTER_STEP = 'core.checkout.after_step';
    // Scheduler
    public const EVENT_SCHEDULER_BEFORE = 'core.scheduler.before';
    public const EVENT_SCHEDULER_AFTER = 'core.scheduler.after';
    // Other
    public const EVENT_GET_PAYMENT_GATEWAYS = 'core.gateways.get_classes';
    public const EVENT_GET_PDF_WRITER = 'core.pdf.get_writer';
    public const EVENT_SEND_MAIL = 'core.mail.send_mail';

    /**
     * @deprecated This no longer gets triggered as of v1.1 and will be removed in v1.4.
     * @see Commerce::EVENT_TRANSACTION_COMPLETED
     * @see Commerce::EVENT_STATE_CART_TO_PROCESSING
     */
    public const EVENT_ORDER_PAYMENT_RECEIVED = 'core.order.payment_received';

    // Namespace, used by Alpacka to load the Commerce settings
    protected $namespace = 'commerce';
    /**
     * An instance of an Adapter, which is used as mapper between the calling code,
     * and the implementation (i.e. MODX Revo, * MODX3 or something else). Very much
     * MODX Revo inspired, but aimed to make future upgrade paths easier.
     *
     * @var modmore\Commerce\Adapter\AdapterInterface $adapter
     */
    public $adapter;

    /**
     * The Composer Autoloader instance.
     *
     * @var Composer\Autoload\ClassLoader $adapter
     */
    public $loader;

    /**
     * The central Symfony Event Dispatcher
     *
     * @var EventDispatcher $dispatcher
     */
    public $dispatcher;

    /**
     * The currency for the current context, or the one configured globally.
     *
     * @var comCurrency
     */
    public $currency;

    /**
     * @var comCurrency[]
     */
    protected $currencies = array();

    /**
     * All currently loaded modules
     *
     * @var ModuleInterface[] $modules
     */
    public $modules = array();

    /**
     * @var bool
     */
    public $debug = false;

    /**
     * @var SchedulerInterface
     */
    private $scheduler;

    /**
     * @var I18n
     */
    private $i18n;

    /**
     * @var ViewInterface
     */
    private $view;

    /**
     * @var Csrf
     */
    public $csrf;

    protected $mode;
    public const MODE_LIVE = 'live';
    public const MODE_TEST = 'test';
    public const MODE_UNIT_TEST = 'unit_test';
    public const MODE_DISABLED = 'disabled';

    private $_enabledCurrencies;
    private $_pdfWriter;

    /**
     * @param modX $instance
     * @param array $config
     * @throws Exception
     */
    public function __construct($instance, array $config = array())
    {
        parent::__construct($instance, $config);
        $this->setVersion(1, 4, 0, 'rc1');

        $mode = $config['mode'] ?? $this->getOption('commerce.mode', null, 'live');
        if (in_array($mode, array(self::MODE_LIVE, self::MODE_TEST, self::MODE_UNIT_TEST, self::MODE_DISABLED), true)) {
            $this->mode = $mode;
        } else {
            $this->mode = self::MODE_TEST;
        }

        // Try to load the Composer auto loader
        global $_commerceAutoloader;
        $this->loader =& $_commerceAutoloader;
//        $this->loader->set('modmore\\Commerce\\', __DIR__);

        // Create a new Adapter/Revolution instance. In the future, there should be some logic here to determine what
        // adapter to use for MODX3 or even Evo or other platforms.
        $this->adapter = new Revolution($instance, $this);

        // Create a new EventDispatcher to handle events for our modules
        $this->dispatcher = new modmore\Commerce\Dispatcher\EventDispatcher();

        // Load some non-autoloading compatible comSimpleObject as it's a core dependency other objects rely on.
        // If they're not loaded by the adapter/MODX, inheritance doesn't work as expected.
        // This also makes the classes available so things like comOrder::STATE_PROCESSING can be used
        $this->adapter->loadClass('comSimpleObject', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comAddress', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrder', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comCancelledOrder', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProcessingOrder', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comCartOrder', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comSessionCartOrder', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItem', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comSessionCartOrderItem', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItemAdjustment', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItemDiscountAdjustment', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItemShippingAdjustment', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItemTax', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comDeliveryType', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderAddress', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderLog', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderMessage', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderEmailMessage', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderShipment', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comPaymentMethod', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comShippingMethod', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProduct', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comResourceProduct', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProductMatrix', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProductMatrixRow', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProductMatrixColumn', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comProductMatrixProduct', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comTransaction', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comTransactionLog', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comOrderItemAdjustment', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comStatus', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comStatusChange', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comStatusChangeAction', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comTaxRate', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comCurrency', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comDiscount', $this->config['model_path'] . 'commerce/');
        $this->adapter->loadClass('comSchedulerTask', $this->config['model_path'] . 'commerce/');

        $this->adapter->loadLexicon('commerce:default', 'commerce:frontend', 'commerce:messages', 'commerce:modules', 'core:default');

        $this->debug = (bool)$this->adapter->getOption('commerce.debug', null, false);

        $this->csrf = new Csrf($this, new Csrf\SessionStorage());

        $locale = $this->getOption('locale', null, 'en_US');
        Countries::setLocale($locale);

        // Halt slightly early during the setup to prevent errors caused by an incomplete setup
        if (array_key_exists('isSetup', $config) && $config['isSetup']) {
            return;
        }

        $this->currency = $this->getCurrency($this->getOption('commerce.currency'));

        if ($this->getMode() !== Commerce::MODE_UNIT_TEST) {
            $this->loadModules();
            $this->c();
            $this->scheduleCoreBackgroundTasks();
        }

        if (
            isset($instance->resource) &&
            ($instance->resource instanceof modResource || $instance->resource instanceof \MODX\Revolution\modResource)
        ) {
            $this->setResource($instance->resource);
        } elseif (
            isset($instance->context) &&
            ($instance->context instanceof modContext || $instance->context instanceof \MODX\Revolution\modContext)
        ) {
            $this->setWorkingContext($instance->context->get('key'));
        }
    }

    /**
     * Registers the following services:
     *
     * cache => modCacheManager
     * @deprecated Never used anywhere, will be removed in v1.2
     */
    public function registerServices()
    {
    }

    public function getMode()
    {
        return $this->mode;
    }


    /**
     * Gets the ID of the currently logged in user.
     *
     * @return int
     */
    public function getCurrentUserId()
    {
        $user = $this->adapter->getUser();
        if ($user && $user->get('id') > 0) {
            return $user->get('id');
        }
        return 0;
    }

    public function loadModules()
    {
        $flag = $this->isTestMode() ? 'enabled_in_test' : 'enabled_in_live';

        /** @var comModule[] $modules */
        $modules = $this->adapter->getCollection('comModule', [
            $flag => true,
        ]);
        foreach ($modules as $module) {
            try {
                $instance = $module->loadModule();
                $instance->initialize($this->dispatcher);

                if ($module->get('error')) {
                    $module->set('error', '');
                    $module->save();
                }

                $this->modules[] = $instance;
            } catch (Error $e) {
                $this->adapter->log(1, '[Commerce] Fatal Error initialising module ' . $module->get('name') . ' (' . $module->get('class_name') . '): ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                $module->set('error', 'Fatal error: ' . $e->getMessage());
                $module->save();
            } catch (Exception $e) {
                $this->adapter->log(1, '[Commerce] ' . get_class($e) . ' initialising module ' . $module->get('name') . ' (' . $module->get('class_name') . '): ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                $module->set('error', get_class($e) . ': ' . $e->getMessage());
                $module->save();
            }
        }

        // Log usage of deprecated/removed events
        $deprecatedEvents = [
            Commerce::EVENT_ORDER_PAYMENT_RECEIVED,
        ];
        foreach ($deprecatedEvents as $deprecatedEvent) {
            $listeners = $this->dispatcher->getListeners($deprecatedEvent);
            foreach ($listeners as $listener) {
                $this->adapter->log(1, '[Commerce] ' . get_class($listener[0]) . '::' . $listener[1] . ' uses a deprecated event that will be removed in Commerce 1.3 - update that module as soon as possible.');
            }
        }
    }

    public function loadModulesFromFiles()
    {
        $directories = array(
            $this->config['core_path'] . 'src/Modules/' => 'modmore\Commerce\Modules\\',
            MODX_CORE_PATH . 'components/commercemodules/' => '',
        );

        foreach ($directories as $directory => $namespace) {
            $this->loadModulesFromDirectory($directory, $namespace, $directory);
        }
    }

    /**
     * Recursively reads through the directory specified to find modules
     *
     * @param $directory
     * @param $namespace
     * @param $base
     */
    public function loadModulesFromDirectory($directory, $namespace, $base)
    {
        if (!is_dir($directory)) {
            return;
        }

        $files = scandir($directory);
        foreach ($files as $file) {
            if (substr($file, 0, 1) === '.') {
                continue;
            }

            // Recursively load modules.. maybe this can be improved performance wise as there could be a lot of dirs
            if (is_dir($directory . $file)) {
                $this->loadModulesFromDirectory($directory . $file . DIRECTORY_SEPARATOR, $namespace, $base);
            } elseif (substr($file, -4) === '.php') {
                $name = substr($file, 0, -4);
                $class = $namespace . substr($directory, strlen($base)) . $name;
                $class = str_replace('/', '\\', $class);
                if (class_exists($class)) {
                    // Using Reflection, make sure this is a proper Module implementation we can use
                    $reflectionClass = new ReflectionClass($class);
                    if ($reflectionClass->isInstantiable() && $reflectionClass->implementsInterface(ModuleInterface::class)) {
                        // It is! Now we can store it, or update an existing record.

                        try {
                            /** @var ModuleInterface $moduleInstance */
                            $moduleInstance = new $class($this);
                        } catch (Throwable $e) {
                            $this->adapter->log(modX::LOG_LEVEL_ERROR, get_class($e) . ' occurred loading module ' . $class .
                                ': ' . $e->getMessage());
                            continue;
                        }

                        $module = $this->adapter->getObject('comModule', ['class_name' => $class]);
                        if (!$module) {
                            /** @var comModule $module */
                            $module = $this->adapter->newObject('comModule');
                        }

                        $classPath = $directory . $file;
                        if (strpos($classPath, $this->config['core_path']) === 0) {
                            $classPath = '';
                        } elseif (strpos($classPath, MODX_CORE_PATH) === 0) {
                            $classPath = str_replace(MODX_CORE_PATH, '{core_path}', $classPath);
                        } elseif (strpos($classPath, MODX_BASE_PATH) === 0) {
                            $classPath = str_replace(MODX_BASE_PATH, '{base_path}', $classPath);
                        }

                        $this->adapter->log(xPDO::LOG_LEVEL_INFO, "Commerce module search found module $class in {$directory}{$file}");

                        $module->fromArray([
                            'name' => $moduleInstance->getName(),
                            'author' => $moduleInstance->getAuthor(),
                            'class_name' => $class,
                            'class_path' => $classPath,
                        ]);
                        $module->save();
                    }
                }
                else {
                    $this->adapter->log(xPDO::LOG_LEVEL_INFO, "Commerce module search found potential module $class, but the class does not exist. Make sure your namespace and class name are correct, and that you have an active autoloader for the namespace. Found in: {$directory}{$file}");
                }
            }
        }
    }

    /**
     * Checks if Commerce is in test mode.
     *
     * @return bool
     */
    public function isTestMode()
    {
        return in_array($this->getMode(), [Commerce::MODE_TEST, Commerce::MODE_UNIT_TEST], true);
    }

    /**
     * Checks if Commerce is currently disabled. All front-end snippets and the likes should check for this value
     * to make it possible to disable Commerce.
     *
     * @return bool
     */
    public function isDisabled()
    {
        return $this->getMode() === Commerce::MODE_DISABLED;
    }

    public function isTaxExclusive()
    {
        return $this->adapter->getOption('commerce.tax_calculation', null, 'exclusive') === 'exclusive';
    }

    /**
     * @return SchedulerInterface
     */
    public function scheduler(): SchedulerInterface
    {
        if (!$this->scheduler) {
            $this->scheduler =  new Scheduler($this);
        }
        return $this->scheduler;
    }

    /**
     * @return I18n
     */
    public function i18n(): I18n
    {
        if (!$this->i18n) {
            $this->i18n = new I18n($this);
        }
        return $this->i18n;
    }

    /**
     * @return ViewInterface|TwigView
     */
    public function view(): ViewInterface
    {
        if (!$this->view) {
            $this->initView();
        }
        return $this->view;
    }

    private function initView(): void
    {
        $view = new TwigView($this, $this->config['templates_path'] . 'default/');

        $paths = [];
        $themes = $this->adapter->getOption('commerce.theme', null, 'default');
        $themes = array_map('trim', explode(',', $themes));
        $themesPaths = $this->adapter->getOption('commerce.themes_path');
        $themesPaths = array_map('trim', explode(',', $themesPaths));
        $themesPaths[] = $this->config['templates_path']; // always check the standard path last

        // Generate all existing combinations of path + theme
        foreach ($themes as $theme) {
            // The default theme is already added and should not be checked in other paths
            if ($theme === 'default') {
                continue;
            }
            foreach ($themesPaths as $themesPath) {
                // If the configured themes_path exists, we check for the configured theme there.
                if (!empty($themesPath) && file_exists($themesPath . $theme . '/')) {
                    $paths[] = $themesPath . $theme . '/';
                }
            }
        }

        // Get uniques and add to the view
        $paths = array_unique($paths);
        foreach ($paths as $path) {
            if (!$view->addTemplatesPath($path)) {
                $this->adapter->log(1, 'Failed adding template path ' . $path . ' to TwigView');
            }
        }

        $this->view = $view;
    }

    /**
     * Given a value, and a supported formatter, this will make it look all nice and tidy.
     *
     * @param $value
     * @param $formatter
     * @return string
     */
    public function formatValue($value, $formatter)
    {
        switch ($formatter) {
            // The "financial" formatter is used for displaying numbers that represent a price.
            // The numbers need to be in cents as this will divide it by a hundred before using the number_format.
            case 'financial':
                return $this->currency->format($value);

            // The "percentage" formatter is used for displaying percentages in a human format
            case 'percentage':
                $value = rtrim(number_format($value, 10, '.', ''), '0');
                $value = explode('.', $value);
                $decimals = isset($value[1]) ? $value[1] : 0;
                $decimalPoint = $this->currency->get('decimal_point');
                $thousandsSep = $this->currency->get('thousands_separator');
                return number_format($value[0], 0, $decimalPoint, $thousandsSep) .
                    (($decimals > 0) ? $decimalPoint . $decimals : '') . '%';

            case 'boolean':
                return $value ? $this->adapter->lexicon('yes') : $this->adapter->lexicon('no');

            // The "filesize" formatter formats a number in bytes into a more human-readable file size in the most
            // appropriate size. Useful when dealing with files (product images, attachments, reports etc).
            //
            // Technically, these units are incorrect because it uses a base of 1024 it should be GiB, MiB etc.. this
            // seems more common-place tho. Maybe something to change in the future.
            case 'filesize':
                $decimalPoint = $this->currency->get('decimal_point');
                if ($value >= 1073741824) {
                    return number_format($value / 1073741824, $decimalPoint) . ' GB';
                } elseif ($value >= 1048576) {
                    return number_format($value / 1048576, $decimalPoint) . ' MB';
                } elseif ($value >= 1024) {
                    return number_format($value / 1024, $decimalPoint) . ' KB';
                } elseif ($value > 1) {
                    return $value . ' bytes';
                } elseif ($value == 1) {
                    return '1 byte';
                } else {
                    return '0 bytes';
                }

            case 'datetime':
                return $this->formatDateTimeValue($value, 'datetime_format');

            case 'date':
                return $this->formatDateTimeValue($value, 'date_format');

            case 'time':
                return $this->formatDateTimeValue($value, 'time_format');
        }
        return $value;
    }

    /**
     * Formats date, time and datetime strings to the format specified in the settings:
     * - commerce.datetime_format
     * - commerce.date_format
     * - commerce.time_format
     * Falls back to MODX manager format settings if available:
     * - manager_date_format
     * - manager_time_format
     * Finally, falls back to default formats.
     *
     * @param int $value
     * @param string $settingKey
     * @return string
     */
    private function formatDateTimeValue(int $value, string $settingKey): string
    {
        if ($value < 1) {
            return '';
        }

        $value += (float)$this->getOption('server_offset_time', null, 0) * 3600;

        // Prioritize using Commerce date/time settings.
        if ($format = $this->getOption("commerce.{$settingKey}")) {
            return $this->isDeprecatedDateFormat($format)
                ? strftime($format, $value)
                : Carbon::createFromTimestamp($value)->format($format);
        }

        // Default formats
        $dateFormat = 'Y-m-d';
        $timeFormat = 'H:i:s T';

        // Different handling for datetime_format
        if ($settingKey === 'datetime_format') {
            $at = strtolower($this->adapter->lexicon('at')) ?? 'at';
            $date = Carbon::createFromTimestamp($value)
                ->format($this->adapter->getOption('manager_date_format', null, $dateFormat, true));
            $time = Carbon::createFromTimestamp($value)
                ->format($this->adapter->getOption('manager_time_format', null, $timeFormat, true));
            return "{$date} {$at} {$time}";
        }

        // Return formatted date or time
        $defaultFormat = $settingKey === 'date_format' ? $dateFormat : $timeFormat;
        $format = $this->adapter->getOption("manager_{$settingKey}", null, $defaultFormat, true);
        return Carbon::createFromTimestamp($value)->format($format);
    }

    /**
     * Checks if the format uses the deprecated srtftime() format params
     * @param string $format
     * @return bool
     */
    private function isDeprecatedDateFormat(string $format): bool
    {
        return preg_match('/%[a-zA-Z]/', $format) === 1;
    }

    public function getCurrency($code)
    {
        if (array_key_exists($code, $this->currencies)) {
            return $this->currencies[$code];
        }
        $currency = $this->adapter->getObject('comCurrency', ['alpha_code' => $code]);
        if ($currency instanceof comCurrency) {
            $this->currencies[$code] = $currency;
            return $currency;
        }
        return false;
    }

    /**
     * Returns an array of comCurrency instances that are currently enabled.
     *
     * @return comCurrency[]
     */
    final public function getEnabledCurrencies()
    {
        if ($this->_enabledCurrencies) {
            return $this->_enabledCurrencies;
        }

        $currencies = $this->getEnabledCurrencyCodes();
        $return = [];
        foreach ($currencies as $currencyCode) {
            $return[$currencyCode] = $this->getCurrency($currencyCode);
        }
        $this->_enabledCurrencies = $return;
        return $return;
    }

    /**
     * Returns an array of currency alpha codes that are enabled for products from cache.
     *
     * @return array
     */
    private function getEnabledCurrencyCodes()
    {
        $pool = $this->adapter->getCacheService('commerce_currencies');
        $cacheKey = 'enabled';

        try {
            $item = $pool->getItem($cacheKey);
            if ($item->isHit()) {
                return (array)$item->get();
            }

            $codes = [];
            /** @var comCurrency $currency */
            foreach ($this->adapter->getIterator('comCurrency', ['active' => true]) as $currency) {
                $codes[] = $currency->get('alpha_code');
            }
            $item->set($codes);
            $pool->save($item);
            return $codes;
        } catch (\Psr\Cache\CacheException $e) {
            $this->adapter->log(1, 'Received exception ' . get_class($e) . ' when getting or saving cached currency objects: ' . $e->getMessage());
        }

        return [];
    }

    public function formatAddress(array $addressInfo, $wrapTag = 'p')
    {
        $formatRepo = new AddressFormatRepository();
        $countryRepo = new CountryRepository();
        $subdivisionRepo = new SubdivisionRepository();
        $locale = $this->getOption('locale', null, 'en_US');
        $formatterOptions = [
            'html_tag' => $wrapTag,
            'locale' => $locale,
        ];
        $formatter = new DefaultFormatter($formatRepo, $countryRepo, $subdivisionRepo, $formatterOptions);

        /** @var Address $address */
        $address = new Address();
        $address = $address->withCountryCode($addressInfo['country']);
        $address = $address->withLocale($locale);

        $firstName = $addressInfo['firstname'] ?? '';
        $lastName = $addressInfo['lastname'] ?? '';
        $fullName = $addressInfo['fullname'] ?? '';
        if (empty($firstName) && !empty($fullName)) {
            $tmp = explode(' ', $fullName);
            $firstName = array_shift($tmp);
            $lastName = implode(' ', $tmp);
        }

        if (!empty($firstName)) {
            $address = $address->withGivenName($firstName);
        }
        if (!empty($lastName)) {
            $address = $address->withFamilyName($lastName);
        }
        if (!empty($addressInfo['company'])) {
            $address = $address->withOrganization($addressInfo['company']);
        }
        if (!empty($addressInfo['address1'])) {
            $address = $address->withAddressLine1($addressInfo['address1']);
        }
        if (!empty($addressInfo['address2'])) {
            if (!empty($addressInfo['address3'])) {
                $addressInfo['address2'] .= "\n" . $addressInfo['address3'];
            }
            $address = $address->withAddressLine2($addressInfo['address2']);
        }
        if (!empty($addressInfo['zip'])) {
            $address = $address->withPostalCode($addressInfo['zip']);
        }
        if (!empty($addressInfo['city'])) {
            $address = $address->withLocality($addressInfo['city']);
        }
        if (!empty($addressInfo['state'])) {
            $address = $address->withAdministrativeArea($addressInfo['state']);
        }

        // Magic!
        try {
            return $formatter->format($address);
        } catch (InvalidArgumentException $e) {
            $this->adapter->log(1, 'Exception ' . get_class($e) . ' with message ' . $e->getMessage() . ' parsing address: ' . json_encode($addressInfo));
            return $firstName . ' ' . $lastName . ' [error formatting address]';
        }
    }

    public function getCountryName($countryCode)
    {
        return Countries::getNameForCode($countryCode) ?: $countryCode;
    }

    public function smartDateFormat($value)
    {
        if (empty($value)) {
            return '';
        }

        if (is_numeric($value)) {
            $value += (float)$this->getOption('server_offset_time', null, 0) * 3600;
            $value = '@' . $value;
        }

        try {
            $dt = new DateTime($value);
            $cdt = new DateTime();
            $diff = $dt->diff($cdt);

            $timezone = (string)$this->adapter->getOption('date_timezone', null, date_default_timezone_get(), true);
            if (!empty($timezone)) {
                $dt->setTimezone(new DateTimeZone($timezone));
            }

            $formattedTime = ' ' . $dt->format($this->getOption('manager_time_format'));
            if ($dt->format('Y-m-d') === $cdt->format('Y-m-d')) {
                return $this->adapter->lexicon('today') . $formattedTime;
            }
            if ($diff->days < 7) {
                $day = strftime('%A', $dt->getTimestamp());
                if (function_exists('mb_detect_encoding') && 'UTF-8' !== mb_detect_encoding($day, 'auto', true)) {
                    $day = utf8_encode($day);
                }
                $day = htmlentities($day);
                return $day . $formattedTime;
            }
            return $dt->format($this->getOption('manager_date_format')) . $formattedTime;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @return WriterInterface
     * @throws \modmore\Commerce\PDF\Exception\PDFException
     */
    public function getPDFWriter()
    {
        if (!$this->_pdfWriter) {
            /** @var PDFWriter $event */
            $event = new PDFWriter();
            $this->dispatcher->dispatch(self::EVENT_GET_PDF_WRITER, $event);
            $writers = $event->getWriters();
            if (count($writers) === 0) {
                throw new \modmore\Commerce\PDF\Exception\PDFException('No PDF Writers installed or properly configured');
            }

            $this->_pdfWriter = reset($writers);
        }

        if (!($this->_pdfWriter instanceof WriterInterface)) {
            throw new \modmore\Commerce\PDF\Exception\PDFException('PDF Writer is not valid');
        }
        return $this->_pdfWriter;
    }

    public function c()
    {
        // Only run if we're in the manager
        if (!$this->modx->context || $this->modx->context->get('key') !== 'mgr') {
            return;
        }
        // Get the public key from the .pubkey file contained in the package directory
        $pubKeyFile = $this->config['core_path'] . '.pubkey';
        $key = file_exists($pubKeyFile) ? file_get_contents($pubKeyFile) : '';
        $domain = $this->modx->getOption('http_host');
        if (strpos($key, '@@') !== false) {
            $pos = strpos($key, '@@');
            $domain = substr($key, 0, $pos);
            $key = substr($key, $pos + 2);
        }
        $check = false;
        // No key? That's a really good reason to check :)
        if (empty($key)) {
            $check = true;
        }
        $host = $this->modx->getOption('http_host');
        // Doesn't the domain in the key file match the current host? Then we should get that sorted out.
        if ($domain !== $host) {
            $check = true;
        }
        // the .pubkey_c file contains a unix timestamp saying when the pubkey was last checked
        $modified = file_exists($pubKeyFile . '_c') ? file_get_contents($pubKeyFile . '_c') : false;
        if (
            !$modified ||
            $modified < (time() - (60 * 60 * 24 * 3)) ||
            $modified > time()
        ) {
            $check = true;
        }
        if (!$check) {
            return;
        }

        $provider = false;
        $c = $this->modx->newQuery('transport.modTransportPackage');
        $c->where(array(
            'signature:LIKE' => 'commerce-%',
        ));
        $c->sortby('installed', 'DESC');
        $c->limit(1);
        $package = $this->modx->getObject('transport.modTransportPackage', $c);
        if ($package) {
            $provider = $package->getOne('Provider');
        }
        if (!$provider) {
            $provider = $this->modx->getObject('transport.modTransportProvider', array(
                'service_url' => 'https://rest.modmore.com/'
            ));
        }
        if ($provider) {
            $this->modx->setOption('contentType', 'default');
            // The params that get sent to the provider for verification
            $consent = (int)$this->adapter->getOption('commerce.data_consent');
            $params = array(
                'key' => $key,
                'package' => 'commerce',
                'package_data' => base64_encode($this->_getShareData($consent)),
            );
            /** @var modRestResponse|\Psr\Http\Message\ResponseInterface $response */
            $path = "license?key=" . urlencode($key) . "&http_host=" . urlencode($host);
            $response = $provider->request($path, 'POST', $params);
            $xml = $response instanceof modRestResponse
                ? $response->toXml()
                : simplexml_load_string($response->getBody()->getContents());
            $valid = (int)$xml->valid;
            // If the key is found to be valid, set the status to true
            if ($valid) {
                // It's possible we've been given a new public key (typically for dev licenses or when user has unlimited)
                // which we will want to update in the pubkey file.
                $updatePublicKey = (bool)$xml->update_pubkey;
                if ($updatePublicKey) {
                    file_put_contents($pubKeyFile, $this->modx->getOption('http_host') . '@@' . (string)$xml->pubkey);
                }
                file_put_contents($pubKeyFile . '_c', time());
                return;
            }
            // If the key is not valid, we have some more work to do.
            $message = (string)$xml->message;
            $age = (int)$xml->case_age;
            $url = (string)$xml->case_url;
            $warning = false;
            if ($age >= 7) {
                $warning = <<<HTML
var warning = '<div class="ui segment"><div class="ui negative message">';
warning += '<div class="header">Warning: Invalid License</div>';
warning += '<p><a href="$url" style="margin-left: 1em;" target="_blank" class="ui primary button right">Fix the license</a>The Commerce license on this site is invalid. <b>If the license issue is not resolved, your shop may be switched to test mode.</b> Please click the button on the right, or contact your development team, to correct the problem.</p>';
warning += '</div></div>';
HTML;
            } elseif ($age >= 2) {
                $warning = <<<HTML
var warning = '<div class="ui segment"><div class="ui negative message">';
warning += '<div class="header">Warning: Invalid License</div>';
warning += '<p><a href="$url" style="margin-left: 1em;" target="_blank" class="ui primary button right">Fix the license</a>There is an issue with the Commerce license on this site. Perhaps your site recently moved to a new domain, or the license was reset? Please click the button on the right or contact your development team to correct the problem.</p>';
warning += '</div></div>';
HTML;
            }
            if ($warning) {
                $output = <<<HTML
<script type="text/javascript">
{$warning}
document.addEventListener("DOMContentLoaded", function() {
    var node = document.createElement('div');
    node.innerHTML = warning;
    document.querySelector('.commerce-tab-content').insertBefore(node.firstChild, document.querySelector('.commerce-tab-content').querySelector('div'));
});
</script>
HTML;
                if ($this->modx->controller instanceof modManagerController || $this->modx->controller instanceof \MODX\Revolution\modManagerController) {
                    $this->modx->controller->addHtml($output);
                } else {
                    $this->modx->regClientHTMLBlock($output);
                }
            }
        } else {
            $this->modx->log(modX::LOG_LEVEL_ERROR, 'UNABLE TO VERIFY MODMORE LICENSE - PROVIDER NOT FOUND!');
            $warning = <<<HTML
var warning = '<div class="ui segment"><div class="ui negative message">';
warning += '<div class="header">Warning: Unable to verify License</div>';
warning += '<p>The modmore.com package provider is missing from your system. As a result, the Commerce license cannot be verified and is assumed invalid. Please restore the package provider or contact your development team. Failure to do so may result in your shop being set to test mode.</p>';
warning += '</div></div>';
HTML;
            $output = <<<HTML
<script type="text/javascript">
{$warning}
document.addEventListener("DOMContentLoaded", function() {
var node = document.createElement('div');
node.innerHTML = warning;
document.querySelector('.commerce-tab-content').insertBefore(node.firstChild, document.querySelector('.commerce-tab-content').querySelector('div'));
});
</script>
HTML;
            if ($this->modx->controller instanceof modManagerController || $this->modx->controller instanceof \MODX\Revolution\modManagerController) {
                $this->modx->controller->addHtml($output);
            } else {
                $this->modx->regClientHTMLBlock($output);
            }
        }
    }

    /**
     * This method retrieves information about the Commerce configuration, sharing it with modmore in
     * the license check request. What this outputs depends on the consent level.
     *
     * The default consent level is 10, which only shares technical information..
     *
     * Changing the consent level can be done with the commerce.data_consent system setting
     *
     * 5+ = class names of enabled modules, payment methods, and shipping methods
     * 7+ = status names + status change names/class names
     * 25+ = order counts (total, year, month) and totals
     *
     * @param int $consent
     * @return string
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    public function _getShareData(int $consent): string
    {
        $data = [
            'level' => $consent,
            'mode' => $this->mode,
            'version' => (string)$this->version,
        ];

        // Basic configuration
        if ($consent >= 3) {
            $data['configuration'] = [];
            $data['configuration']['theme'] = $this->adapter->getOption('commerce.theme');
            $data['configuration']['different_theme_path'] = '' !== $this->adapter->getOption('commerce.themes_path');
            $data['configuration']['tax_calculation'] = $this->adapter->getOption('commerce.tax_calculation');
            $data['configuration']['register_checkout_css'] = $this->adapter->getOption('commerce.register_checkout_css');
            $data['configuration']['checkout_requires_account'] = $this->adapter->getOption('commerce.checkout_requires_account');
            $data['configuration']['checkout_show_account_step'] = $this->adapter->getOption('commerce.checkout_show_account_step');
            $data['configuration']['default_currency'] = $this->adapter->getOption('commerce.currency');

            $data['currencies'] = [];
            foreach ($this->getEnabledCurrencies() as $currency) {
                $data['currencies'][] = $currency->get('alpha_code');
            }
        }

        // consent level 5 = modules/payment/shipping classes/currencies
        if ($consent >= 5) {
            $data['modules'] = [];
            foreach ($this->adapter->getIterator('comModule', ['enabled_in_live' => true]) as $module) {
                $data['modules'][] = $module->get('class_name');
            }

            $data['payment_gateways'] = [];
            foreach (
                $this->adapter->getIterator('comPaymentMethod', [
                'enabled_in_live' => true,
                'removed' => false
                ]) as $pm
            ) {
                $data['payment_gateways'][] = [
                    'name' => $pm->get('name'),
                    'type' => $pm->get('gateway'),
                ];
            }

            $data['shipping_methods'] = [];
            foreach (
                $this->adapter->getIterator('comShippingMethod', [
                'enabled_in_live' => true,
                'removed' => false
                ]) as $shipping
            ) {
                $data['shipping_methods'][] = [
                    'name' => $shipping->get('name'),
                    'type' => $shipping->get('class_key'),
                ];
            }
        }

        // consent level 7 = statuses
        if ($consent >= 7) {
            $data['statuses'] = [];
            foreach (
                $this->adapter->getIterator('comStatus', [
                'removed' => false
                ]) as $status
            ) {
                $statusInfo = [
                    'name' => $status->get('name'),
                    'changes' => [],
                ];
                /** @var comStatusChange[] $changes */
                $changes = $status->getMany('Changes');
                foreach ($changes as $change) {
                    $changeInfo = [
                        'name' => $change->get('name'),
                        'target' => $change->getTargetStatus()->get('name'),
                        'actions' => [],
                    ];
                    $actions = $change->getAvailableActions();
                    foreach ($actions as $action) {
                        $changeInfo['actions'][] = [
                            'name' => $action->get('name'),
                            'type' => $action->get('class_key')
                        ];
                    }
                    $statusInfo['changes'][] = $changeInfo;
                }
                $data['statuses'][] = $statusInfo;
            }
        }

        if ($consent >= 10) {
            $data['catalog_integration'] = [
                'tv_products' => $this->adapter->getCount('modTemplateVar', ['type' => 'commerce_products']),
                'tv_matrix' => $this->adapter->getCount('modTemplateVar', ['type' => 'commerce_matrix']),
            ];
        }

        if ($consent >= 15) {
            $data['product_types'] = [
                '*' => $this->adapter->getCount('comProduct', ['removed' => false]),
            ];
            $types = ['comProduct'] + $this->adapter->getDescendants('comProduct');
            foreach ($types as $productType) {
                $data['product_types'][$productType] = $this->adapter->getCount('comProduct', [
                    'class_key' => $productType,
                    'removed' => false,
                ]);
            }
        }

        // consent level 20 = quantitative sales data
        if ($consent >= 20) {
            $data['orders'] = [];
            $orderTypes = ['comCompletedOrder', 'comProcessingOrder'];
            $data['orders']['*'] = $this->adapter->getCount('comOrder', [
                'test' => false,
                'class_key:IN' => $orderTypes,
            ]);
            $data['orders']['12m'] = $this->adapter->getCount('comOrder', [
                'test' => false,
                'class_key:IN' => $orderTypes,
                'received_on:>' => strtotime('-12 months'),
            ]);
            $data['orders']['1m'] = $this->adapter->getCount('comOrder', [
                'test' => false,
                'class_key:IN' => $orderTypes,
                'AND:received_on:>' => strtotime('-1 months'),
            ]);
        }

        if ($consent >= 25) {
            $data['revenue'] = [];

            foreach ($this->getEnabledCurrencies() as $currency) {
                $currencyCode = $currency->get('alpha_code');
                $dataForCurrency = [];
                $dataForCurrency['*'] = $this->getSum('comOrder', 'total_ex_tax', [
                    'test' => false,
                    'class_key:IN' => $orderTypes,
                    'AND:currency:=' => $currencyCode,
                ]);
                $dataForCurrency['12m'] = $this->getSum('comOrder', 'total_ex_tax', [
                    'test' => false,
                    'class_key:IN' => $orderTypes,
                    'AND:currency:=' => $currencyCode,
                    'AND:received_on:>' => strtotime('-12 months'),
                ]);
                $dataForCurrency['1m'] = $this->getSum('comOrder', 'total_ex_tax', [
                    'test' => false,
                    'class_key:IN' => $orderTypes,
                    'AND:currency:=' => $currencyCode,
                    'AND:received_on:>' => strtotime('-1 month'),
                ]);

                $data['revenue'][$currencyCode] = $dataForCurrency;
            }
        }

        return json_encode($data);
    }

    private function getSum($class, $field, array $criteria)
    {
        $c = $this->adapter->newQuery($class);
        $c->select('SUM(' . $field . ') as result');
        $c->where($criteria);
        if ($c->prepare() && $c->stmt->execute()) {
            $num = (float)$c->stmt->fetchColumn();
            $num = $num / 100;
            return number_format($num, 2);
        }
        return '0.00';
    }

    public function setWorkingContext($key, $switchLanguage = false)
    {
        $ctx = parent::setWorkingContext($key);
        if ($ctx !== false && $key !== 'mgr') {
            // Make sure we reload settings from ClientConfig as well if that's in context_aware model
            if ($this->getBooleanOption('clientconfig.context_aware', null, false)) {
                $path = $this->getOption('clientconfig.core_path', null, $this->getOption('core_path') . 'components/clientconfig/');
                $path .= 'model/clientconfig/';
                $clientConfig = $this->modx->getService('clientconfig', 'ClientConfig', $path);

                if ($clientConfig instanceof ClientConfig) {
                    $settings = $clientConfig->getSettings($key);

                    /* Make CC settings available as [[++tags]] */
                    $this->modx->setPlaceholders($settings, '+');

                    /* Make CC settings available on the working context */
                    foreach ($settings as $settingKey => $value) {
                        // as Commerce explicitly prefers the wctx over global, we don't have to override global values ($modx->setOption)
                        // Note that we can't use setOption on a context and instead write to the public property directly
                        // modContext->setOption writes to $_options instead of $config, causing it to not apply in getOption calls
                        $this->wctx->config[$settingKey] = $value;
                    }
                }
            }

            // Make sure we switch the language as well
            if ($switchLanguage) {
                $ck = $ctx->getOption('cultureKey');
                $this->switchLanguage($ck);
            }
        }
        return $ctx;
    }

    public function switchLanguage($lang): void
    {
        $this->modx->setOption('cultureKey', $lang);
        $this->adapter->loadLexicon("{$lang}:commerce:default", "{$lang}:commerce:frontend", "{$lang}:commerce:messages", "{$lang}:commerce:modules", "{$lang}:core:default");
    }

    private function scheduleCoreBackgroundTasks(): void
    {
        // Every minute, release expired order locks.
        $this->scheduler()->repeat('modmore\Commerce\Maintenance::releaseOrderLocks', new Interval());

        // Every 30 minutes, clear up old tasks from the log
        $this->scheduler()->repeat('modmore\Commerce\Maintenance::cleanupTasks', Interval::hourly('0,30'));
    }
}
