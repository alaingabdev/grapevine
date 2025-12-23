<?php

namespace modmore\Commerce\Admin;

use modmore\Commerce\Admin\Invoice\Download;
use modmore\Commerce\Admin\Order\Transactions\Capture;
use modmore\Commerce\Events\Admin\GeneratorEvent;
use modmore\Commerce\Events\Admin\TopNavMenu;
use modmore\Commerce\Exceptions\NotFoundException;
use modmore\Commerce\Services\Csrf\InvalidTokenException;

class Generator implements GeneratorInterface
{
    /** @var \Commerce */
    public $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface */
    public $adapter;

    public $generatedPage;
    /** @var array An array of page classes */
    protected $pages = [];

    /** @var array an array of javascript files to load */
    protected $_javascript = [];
    /** @var array an array of javascript files to load */
    protected $_css = [];

    /** @var array an array of html fragments to add to the page head */
    protected $_html = [];

    public function __construct(\Commerce $commerce)
    {
        $this->commerce =& $commerce;
        $this->adapter =& $commerce->adapter;
    }

    /**
     * @param string $key
     * @param string $class
     * @return $this
     */
    public function addPage($key, $class)
    {
        $this->pages[$key] = $class;
        return $this;
    }

    /**
     * @param string $key
     * @return false|string The class name
     */
    public function findPage($key)
    {
        if (array_key_exists($key, $this->pages)) {
            return $this->pages[$key];
        }
        return false;
    }

    /**
     * @param string $pageKey
     * @param array $options
     * @return string
     */
    public function generate($pageKey, array $options = [])
    {
        $pageClass = $this->findPage($pageKey);
        if (!$pageClass) {
            $pageClass = Pages\Error::class;
        }

        /** @var bool|Page $page */
        $page = false;
        if (class_exists($pageClass)) {
            try {
                $page = new $pageClass($this->commerce, $options, $this);
            } catch (NotFoundException $e) {
                $page = new Pages\Error($this->commerce, [
                    'title' => $this->adapter->lexicon('commerce.error_not_found'),
                    'text' => $e->getMessage(),
                ], $this);
            } catch (\Error $e) {
                $page = new Pages\Error($this->commerce, [
                    'title' => $this->adapter->lexicon('commerce.error'),
                    'text' => $e->getMessage(),
                ], $this);
            } catch (\Exception $e) {
                $page = new Pages\Error($this->commerce, [
                    'title' => $this->adapter->lexicon('commerce.error'),
                    'text' => $e->getMessage(),
                ], $this);
            }
        }

        if (!($page instanceof Page)) {
            $page = new Pages\Error($this->commerce, [
                'title' => $this->adapter->lexicon('commerce.error'),
                'text' => 'Could not create page.'
            ], $this);
        }

        $perms = $pageClass::$permissions;
        foreach ($perms as $perm) {
            if (!$this->adapter->hasPermission($perm)) {
                $page = new Pages\PermissionDenied($this->commerce, [
                    'permissions' => $pageClass::$permissions,
                    'request' => $pageKey,
                ], $this);
            }
        }

        $page->setUp();
        $this->generatedPage = $page;

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        try {
            $generated = $page->generate($options);

            // Generate the full response, menu and all.
            $menu = $this->getTopMenu($page);
            $ctx = array(
                'page' => $page->getMeta(),
                'generated' => $generated,
                'menu' => $menu,
                'submenu' => $page->getSubmenu($menu),
                'menu_active' => $page->getTopMenuActiveKey(),
                'submenu_active' => $page->getSubMenuActiveKey(),
                'mode' => $this->commerce->getMode(),
                'version' => (string)$this->commerce->version,
                'assets_url' => $this->commerce->config['assets_url'],
            );

            $response = $this->commerce->view()->render('admin/revolution.twig', $ctx);

            // Quit early if we're using AJAX
            if ($isAjax) {
                $full = array_key_exists('_commerce_ajax_full', $options) && (bool)$options['_commerce_ajax_full'];
                if ($full) {
                    echo $response;
                } else {
                    echo $generated;
                }
                @session_write_close();
                exit();
            }

            return $response;
        } catch (InvalidTokenException $e) {
            $message = '<h2>Security Error</h2><p>Your CSRF token is invalid. Please refresh the page to generate a new one.</p>';

            if ($isAjax) {
                echo $message;
                @session_write_close();
                exit();
            }

            $ctx = array(
                'page' => $page->getMeta(),
                'generated' => $message,
                'menu' => [],
                'submenu' => [],
                'menu_active' => '',
                'submenu_active' => '',
                'mode' => $this->commerce->getMode(),
            );

            return $this->commerce->view()->render('admin/revolution.twig', $ctx);
        } catch (\Error $e) {
            $message = '<h2>A fatal error occurred generating the page</h2><h3>Exception: ' . $e->getMessage() . '</h3><pre>' . $e->getTraceAsString() . '</pre>';

            if ($isAjax) {
                echo $message;
                @session_write_close();
                exit();
            }

            $ctx = array(
                'page' => $page->getMeta(),
                'generated' => $message,
                'menu' => [],
                'submenu' => [],
                'menu_active' => '',
                'submenu_active' => '',
                'mode' => $this->commerce->getMode(),
            );

            return $this->commerce->view()->render('admin/revolution.twig', $ctx);
        } catch (\Exception $e) {
            $message = '<h2>An exception occurred generating the page</h2><h3>Exception: ' . $e->getMessage() . '</h3><pre>' . $e->getTraceAsString() . '</pre>';

            if ($isAjax) {
                echo $message;
                @session_write_close();
                exit();
            }

            $ctx = array(
                'page' => $page->getMeta(),
                'generated' => $message,
                'menu' => [],
                'submenu' => [],
                'menu_active' => '',
                'submenu_active' => '',
                'mode' => $this->commerce->getMode(),
            );

            return $this->commerce->view()->render('admin/revolution.twig', $ctx);
        }
    }

    /**
     * Collects the pages for this application, both from a "hardcoded" list of core pages, and
     * by dispatching an event that allows modules to define or overwrite their own.
     */
    public function collectPages()
    {
        $this->addPage('dashboard', '\modmore\Commerce\Admin\Dashboard\Standard');

        // Orders (listings)
        $this->addPage('orders', '\modmore\Commerce\Admin\Orders\Overview');
        $this->addPage('orders/batch/status_change', '\modmore\Commerce\Admin\Orders\Batch\StatusChange');

        // Order (detail/actions)
        $this->addPage('order', '\modmore\Commerce\Admin\Order\Overview');
        $this->addPage('order/create', '\modmore\Commerce\Admin\Order\Create');
        $this->addPage('order/set_status', '\modmore\Commerce\Admin\Order\SetStatus');
        $this->addPage('order/log', '\modmore\Commerce\Admin\Order\Log\Overview');
        $this->addPage('order/messages', '\modmore\Commerce\Admin\Order\Messages\Overview');
        $this->addPage('order/messages/update', '\modmore\Commerce\Admin\Order\Messages\Update');
        $this->addPage('order/messages/create', '\modmore\Commerce\Admin\Order\Messages\Create');
        $this->addPage('order/messages/send', '\modmore\Commerce\Admin\Order\Messages\Send');
        $this->addPage('order/messages/view_content', '\modmore\Commerce\Admin\Order\Messages\ViewContent');
        $this->addPage('order/items/update', '\modmore\Commerce\Admin\Order\Items\Update');
        $this->addPage('order/items/create', '\modmore\Commerce\Admin\Order\Items\Create');
        $this->addPage('order/items/delete', '\modmore\Commerce\Admin\Order\Items\Delete');
        $this->addPage('order/products/update', '\modmore\Commerce\Admin\Order\Products\Update');
        $this->addPage('order/products/create', '\modmore\Commerce\Admin\Order\Products\Create');
        $this->addPage('order/products/delete', '\modmore\Commerce\Admin\Order\Products\Delete');
        $this->addPage('order/shipments/create', '\modmore\Commerce\Admin\Order\Shipments\Create');
        $this->addPage('order/shipments/update', '\modmore\Commerce\Admin\Order\Shipments\Update');
        $this->addPage('order/shipments/delete', '\modmore\Commerce\Admin\Order\Shipments\Delete');
        $this->addPage('order/addresses/create', '\modmore\Commerce\Admin\Order\Addresses\Create');
        $this->addPage('order/addresses/update', '\modmore\Commerce\Admin\Order\Addresses\Update');
        $this->addPage('order/transactions/create', '\modmore\Commerce\Admin\Order\Transactions\Create');
        $this->addPage('order/transactions/update', '\modmore\Commerce\Admin\Order\Transactions\Update');
        $this->addPage('order/transactions/capture', Capture::class);
        $this->addPage('transaction', '\modmore\Commerce\Admin\Transaction\Overview');
        $this->addPage('transaction/log', Transaction\Log\Overview::class);
        $this->addPage('invoice/download', Download::class);

        // Products
        $this->addPage('products', '\modmore\Commerce\Admin\Products\Overview');
        $this->addPage('products/link', '\modmore\Commerce\Admin\Products\Link');
        $this->addPage('products/bundles', '\modmore\Commerce\Admin\Products\Bundles');
        $this->addPage('product', '\modmore\Commerce\Admin\Product\Overview');
        $this->addPage('product/create', '\modmore\Commerce\Admin\Product\Create');
        $this->addPage('product/update', '\modmore\Commerce\Admin\Product\Update');
        $this->addPage('product/duplicate', '\modmore\Commerce\Admin\Product\Duplicate');
        $this->addPage('product/delete', '\modmore\Commerce\Admin\Product\Delete');

        // Configuration
        $this->addPage('configuration', '\modmore\Commerce\Admin\Configuration\Overview');
        $this->addPage('configuration/checklist/set_mode', '\modmore\Commerce\Admin\Configuration\Checklist\SetMode');
        $this->addPage('configuration/about', '\modmore\Commerce\Admin\Configuration\About');
        $this->addPage('configuration/data-sharing', Configuration\DataSharing::class);

        // Configuration > Statuses
        $this->addPage('configuration/statuses', '\modmore\Commerce\Admin\Configuration\Statuses\Overview');
        $this->addPage('configuration/statuses/create', '\modmore\Commerce\Admin\Configuration\Statuses\Create');
        $this->addPage('configuration/statuses/update', '\modmore\Commerce\Admin\Configuration\Statuses\Update');
        $this->addPage('configuration/statuses/delete', '\modmore\Commerce\Admin\Configuration\Statuses\Delete');
        $this->addPage('configuration/statuses/set_draft_status', '\modmore\Commerce\Admin\Configuration\Statuses\SetDraftStatus');
        $this->addPage('configuration/statuses/set_paid_change', '\modmore\Commerce\Admin\Configuration\Statuses\SetPaidChange');

        // Configuration > Statuses > Status Changes
        $this->addPage('configuration/statuses/change/overview', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Overview');
        $this->addPage('configuration/statuses/change/create', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Create');
        $this->addPage('configuration/statuses/change/update', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Update');
        $this->addPage('configuration/statuses/change/delete', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Delete');
        // Configuration > Statuses > Status Changes > Actions
        $this->addPage('configuration/statuses/change/actions/create', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Actions\Create');
        $this->addPage('configuration/statuses/change/actions/update', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Actions\Update');
        $this->addPage('configuration/statuses/change/actions/delete', '\modmore\Commerce\Admin\Configuration\Statuses\Change\Actions\Delete');

        // Configuration > Payment Methods
        $this->addPage('configuration/payment_methods', '\modmore\Commerce\Admin\Configuration\PaymentMethods\Overview');
        $this->addPage('configuration/payment_methods/create', '\modmore\Commerce\Admin\Configuration\PaymentMethods\Create');
        $this->addPage('configuration/payment_methods/update', '\modmore\Commerce\Admin\Configuration\PaymentMethods\Update');
        $this->addPage('configuration/payment_methods/delete', '\modmore\Commerce\Admin\Configuration\PaymentMethods\Delete');

        // Configuration > Delivery Types
        $this->addPage('configuration/delivery_types', '\modmore\Commerce\Admin\Configuration\DeliveryTypes\Overview');
        $this->addPage('configuration/delivery_types/create', '\modmore\Commerce\Admin\Configuration\DeliveryTypes\Create');
        $this->addPage('configuration/delivery_types/update', '\modmore\Commerce\Admin\Configuration\DeliveryTypes\Update');
        $this->addPage('configuration/delivery_types/delete', '\modmore\Commerce\Admin\Configuration\DeliveryTypes\Delete');
        $this->addPage('configuration/delivery_types/set_default', '\modmore\Commerce\Admin\Configuration\DeliveryTypes\SetDefault');

        // Configuration > Shipping Methods
        $this->addPage('configuration/shipping_methods', '\modmore\Commerce\Admin\Configuration\ShippingMethods\Overview');
        $this->addPage('configuration/shipping_methods/create', '\modmore\Commerce\Admin\Configuration\ShippingMethods\Create');
        $this->addPage('configuration/shipping_methods/update', '\modmore\Commerce\Admin\Configuration\ShippingMethods\Update');
        $this->addPage('configuration/shipping_methods/delete', '\modmore\Commerce\Admin\Configuration\ShippingMethods\Delete');

        // Configuration > Modules
        $this->addPage('configuration/modules', '\modmore\Commerce\Admin\Configuration\Modules\Overview');
        $this->addPage('configuration/modules/update', '\modmore\Commerce\Admin\Configuration\Modules\Update');

        // Configuration > Tax Groups
        $this->addPage('configuration/tax_groups', '\modmore\Commerce\Admin\Configuration\TaxGroups\Overview');
        $this->addPage('configuration/tax_groups/create', '\modmore\Commerce\Admin\Configuration\TaxGroups\Create');
        $this->addPage('configuration/tax_groups/update', '\modmore\Commerce\Admin\Configuration\TaxGroups\Update');
        $this->addPage('configuration/tax_groups/delete', '\modmore\Commerce\Admin\Configuration\TaxGroups\Delete');
        $this->addPage('configuration/tax_groups/set_default', '\modmore\Commerce\Admin\Configuration\TaxGroups\SetDefault');
        $this->addPage('configuration/tax_groups/rules', '\modmore\Commerce\Admin\Configuration\TaxGroups\Rules\Overview');
        $this->addPage('configuration/tax_groups/rules/update', '\modmore\Commerce\Admin\Configuration\TaxGroups\Rules\Update');
        $this->addPage('configuration/tax_groups/rules/create', '\modmore\Commerce\Admin\Configuration\TaxGroups\Rules\Create');
        $this->addPage('configuration/tax_groups/rules/delete', '\modmore\Commerce\Admin\Configuration\TaxGroups\Rules\Delete');

        // Configuration > Tax Rates
        $this->addPage('configuration/taxrates', '\modmore\Commerce\Admin\Configuration\TaxRates\Overview');
//        $this->addPage('configuration/taxrates/create', '\modmore\Commerce\Admin\Configuration\TaxRates\Create');
//        $this->addPage('configuration/taxrates/update', '\modmore\Commerce\Admin\Configuration\TaxRates\Update');

        // Configuration > Currencies
        $this->addPage('configuration/currencies', '\modmore\Commerce\Admin\Configuration\Currencies\Overview');
        $this->addPage('configuration/currencies/create', '\modmore\Commerce\Admin\Configuration\Currencies\Create');
        $this->addPage('configuration/currencies/update', '\modmore\Commerce\Admin\Configuration\Currencies\Update');
        $this->addPage('configuration/currencies/delete', '\modmore\Commerce\Admin\Configuration\Currencies\Delete');
        $this->addPage('configuration/currencies/set_default', '\modmore\Commerce\Admin\Configuration\Currencies\SetDefault');

        // Configuration > Scheduled Tasks
        $this->addPage('configuration/scheduled_tasks', '\modmore\Commerce\Admin\Configuration\ScheduledTasks\Overview');
        $this->addPage('configuration/scheduled_tasks/error', '\modmore\Commerce\Admin\Configuration\ScheduledTasks\Error');

        // Reports
        $this->addPage('reports', '\modmore\Commerce\Admin\Reports\Overview');

        // Product matrix
        $this->addPage('matrix/create', Matrix\Create::class);
        $this->addPage('matrix/update', Matrix\Update::class);
        $this->addPage('matrix/duplicate', Matrix\Duplicate::class);
        $this->addPage('matrix/reassign', Matrix\Reassign::class);
        $this->addPage('matrix/row/update', Matrix\Row\Update::class);
        $this->addPage('matrix/row/create', Matrix\Row\Create::class);
        $this->addPage('matrix/row/delete', Matrix\Row\Delete::class);
        $this->addPage('matrix/column/update', Matrix\Column\Update::class);
        $this->addPage('matrix/column/create', Matrix\Column\Create::class);
        $this->addPage('matrix/column/delete', Matrix\Column\Delete::class);

        $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_INIT_GENERATOR, new GeneratorEvent($this));
    }

    public function getTopMenu(Page $activePage)
    {
        return $this->getTopMenuItems($activePage);
    }

    public function getTopMenuItems(Page $activePage)
    {
        $items = array(
            'dashboard' => array(
                'name' => $this->adapter->lexicon('commerce.dashboard'),
                'key' => 'dashboard',
                'link' => $this->adapter->makeAdminUrl('dashboard'),
                'submenu' => [],
            ),
            'orders' => array(
                'name' => $this->adapter->lexicon('commerce.orders'),
                'key' => 'orders',
                'link' => $this->adapter->makeAdminUrl('orders'),
                'submenu' => [
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.orders_draft'),
                        'key' => 'orders/state_' . \comOrder::STATE_CART,
                        'icon' => 'icon icon-shopping-cart',
                        'link' => $this->adapter->makeAdminUrl('orders', ['state' => \comOrder::STATE_CART]),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.orders_processing'),
                        'key' => 'orders/state_' . \comOrder::STATE_PROCESSING,
                        'icon' => 'icon icon-arrow-circle-right',
                        'link' => $this->adapter->makeAdminUrl('orders'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.orders_completed'),
                        'key' => 'orders/state_' . \comOrder::STATE_COMPLETED,
                        'icon' => 'icon icon-check-circle',
                        'link' => $this->adapter->makeAdminUrl('orders', ['state' => \comOrder::STATE_COMPLETED]),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.orders_cancelled'),
                        'key' => 'orders/state_' . \comOrder::STATE_CANCELLED,
                        'icon' => 'icon icon-ban',
                        'link' => $this->adapter->makeAdminUrl('orders', ['state' => \comOrder::STATE_CANCELLED]),
                    ],
//                    [
//                        'name' => $this->adapter->lexicon('commerce.menu.orders_unknown'),
//                        'key' => 'orders/state_' . \comOrder::STATE_UNKNOWN,
//                        'icon' => 'icon icon-question-circle',
//                        'link' => $this->adapter->makeAdminUrl('orders', ['state' => \comOrder::STATE_UNKNOWN]),
//                    ],
                ],
            ),
            'products' => array(
                'name' => $this->adapter->lexicon('commerce.products'),
                'key' => 'products',
                'link' => $this->adapter->makeAdminUrl('products'),
                'submenu' => [
                    [
                        'name' => $this->adapter->lexicon('commerce.all_products'),
                        'key' => 'products',
                        'link' => $this->adapter->makeAdminUrl('products'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.bundle_products'),
                        'key' => 'products/bundles',
                        'link' => $this->adapter->makeAdminUrl('products/bundles'),
                    ],
                ],
            ),
            'discounts' => array(
                'name' => $this->adapter->lexicon('commerce.discounts'),
                'key' => 'discounts',
                'link' => $this->adapter->makeAdminUrl('discounts'),
                'submenu' => [],
            ),
            'reports' => array(
                'name' => $this->adapter->lexicon('commerce.reports'),
                'key' => 'reports',
                'icon' => 'icon icon-database',
                'link' => $this->adapter->makeAdminUrl('reports'),
                'submenu' => [],
            ),
            'configuration' => array(
                'name' => $this->adapter->lexicon('commerce.menu.configuration'),
                'key' => 'configuration',
                'icon' => 'icon icon-cogs',
                'link' => $this->adapter->makeAdminUrl('configuration'),
                'submenu' => [
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.configuration_general'),
                        'key' => 'configuration',
                        'icon' => 'icon icon-cogs',
                        'link' => $this->adapter->makeAdminUrl('configuration'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.configuration_statuses'),
                        'key' => 'configuration/statuses',
                        'icon' => 'icon icon-refresh',
                        'link' => $this->adapter->makeAdminUrl('configuration/statuses'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.configuration_payment_methods'),
                        'key' => 'configuration/payment_methods',
                        'icon' => 'icon icon-credit-card',
                        'link' => $this->adapter->makeAdminUrl('configuration/payment_methods'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.delivery_types'),
                        'key' => 'configuration/delivery_types',
                        'icon' => 'icon icon-object-group',
                        'link' => $this->adapter->makeAdminUrl('configuration/delivery_types'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.configuration_shipping_methods'),
                        'key' => 'configuration/shipping_methods',
                        'icon' => 'icon icon-ship',
                        'link' => $this->adapter->makeAdminUrl('configuration/shipping_methods'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.currencies'),
                        'key' => 'configuration/currencies',
                        'icon' => 'icon icon-usd',
                        'link' => $this->adapter->makeAdminUrl('configuration/currencies'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.tax_groups'),
                        'key' => 'configuration/tax_groups',
                        'icon' => 'icon icon-percent',
                        'link' => $this->adapter->makeAdminUrl('configuration/tax_groups'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.tax_rates'),
                        'key' => 'configuration/taxrates',
                        'icon' => 'icon icon-list',
                        'link' => $this->adapter->makeAdminUrl('configuration/taxrates'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.scheduled_tasks'),
                        'key' => 'configuration/scheduled_tasks',
                        'icon' => 'icon icon-calendar-check-o',
                        'link' => $this->adapter->makeAdminUrl('configuration/scheduled_tasks'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.configuration_modules'),
                        'key' => 'configuration/modules',
                        'icon' => 'icon icon-plus-circle',
                        'link' => $this->adapter->makeAdminUrl('configuration/modules'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.about'),
                        'key' => 'configuration/about',
                        'icon' => 'icon icon-info',
                        'link' => $this->adapter->makeAdminUrl('configuration/about'),
                    ],
                    [
                        'name' => $this->adapter->lexicon('commerce.menu.data_sharing'),
                        'key' => 'configuration/data-sharing',
                        'icon' => 'icon icon-info',
                        'link' => $this->adapter->makeAdminUrl('configuration/data-sharing'),
                    ],
                ],
            ),
        );

        // Fire an event so people can hook into the way this menu is built before it happens
        $event = new TopNavMenu($items, $activePage);
        $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_GET_MENU, $event);
        $items = $event->getItems();

        if (array_key_exists('discounts', $items)) {
            if (count($items['discounts']['submenu']) > 0) {
                $items['discounts']['link'] = $items['discounts']['submenu'][0]['link'];
            } else {
                unset($items['discounts']);
            }
        }

        foreach ($items as $i => $item) {
            // Check permissions for the submenus
            foreach ($item['submenu'] as $subIndex => $subItem) {
                $key = array_key_exists('key', $subItem) ? $subItem['key'] : '';
                if (!array_key_exists($key, $this->pages) || !class_exists($this->pages[$key])) {
                    continue;
                }

                $class = $this->pages[$key];
                $perms = $class::$permissions;
                foreach ($perms as $perm) {
                    if (!$this->adapter->hasPermission($perm)) {
                        unset($items[$i]['submenu'][$subIndex]);
                    }
                }
            }

            // Check permissions for the menu item itself
            $key = array_key_exists('key', $item) ? $item['key'] : '';
            if (!array_key_exists($key, $this->pages) || !class_exists($this->pages[$key])) {
                continue;
            }

            $class = $this->pages[$key];
            $perms = $class::$permissions;
            foreach ($perms as $perm) {
                if (!$this->adapter->hasPermission($perm)) {
                    unset($items[$i]);
                }
            }
        }

        return $items;
    }

    public function addJavaScript($url)
    {
        $this->_javascript[] = $url;
    }

    public function addCSS($url)
    {
        $this->_css[] = $url;
    }

    public function addHTMLFragment($fragment)
    {
        $this->_html[] = $fragment;
    }

    public function collectJavaScript()
    {
        $js = [];
        $js[] = $this->commerce->config['assets_url'] . 'backend/bower_components/chart.js/dist/Chart.bundle.js';
        $js[] = $this->commerce->config['assets_url'] . 'backend/bower_components/promise-polyfill/promise.min.js';
        $js[] = $this->commerce->config['assets_url'] . 'backend/dist/polyfills.js';
        $js[] = $this->commerce->config['assets_url'] . 'backend/bower_components/choices.js/assets/scripts/dist/choices.min.js';
        $js[] = $this->commerce->config['assets_url'] . 'backend/bower_components/dragula.js/dist/dragula.js';
        $js[] = $this->commerce->config['assets_url'] . 'backend/bower_components/thedatepicker/dist/the-datepicker.min.js';

        $js = array_merge($js, $this->_javascript);

        $js[] = $this->commerce->config['assets_url'] . 'backend/dist/commerce.js';
        return $js;
    }

    /**
     * @return array
     */
    public function collectCSS()
    {
        $css = [];
        $css[] = $this->commerce->config['assets_url'] . 'backend/semantic/dist/semantic.min.css';
        $css[] = $this->commerce->config['assets_url'] . 'backend/bower_components/choices.js/assets/styles/css/choices.custom.css';
        $css[] = $this->commerce->config['assets_url'] . 'backend/dist/flag-icons/css/flag-icons.min.css';

        $css = array_merge($css, $this->_css);
        return $css;
    }

    /**
     * @return array
     */
    public function collectHTMLFragments()
    {
        $html = [];

        $currency = $this->commerce->currency;
        if (!$currency) {
            $currency = $this->commerce->adapter->newObject('comCurrency');
        }

        $config = [
            'connector_url' => $this->commerce->config['connector_url'],
            'media' => [
                'source' => $this->adapter->getOption('commerce.media.source'),
                'base_url' => $this->adapter->getOption('commerce.media.base_url'),
                'image_types' => $this->adapter->getOption('commerce.media.image_types'),
            ],
            'wctx' => $this->commerce->wctx ? $this->commerce->wctx->get('key') : 'mgr',
        ];

        $html[] = '<style type="text/css">html { font-size: 14px; } .commerce-container { overflow-x: hidden; overflow-y: auto; }</style>';
        $html[] = '<script type="text/javascript">window.Commerce = window.Commerce || {};
Commerce.Currency = ' . json_encode($currency->toArray()) . ';
Commerce.Config = ' . json_encode($config) . ';</script>';

        $html = array_merge($html, $this->_html);
        return $html;
    }
}
