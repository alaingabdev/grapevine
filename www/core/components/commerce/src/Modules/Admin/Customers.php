<?php

namespace modmore\Commerce\Modules\Admin;

use modmore\Commerce\Admin\Generator;
use modmore\Commerce\Events\Admin\GeneratorEvent;
use modmore\Commerce\Events\Admin\TopNavMenu as TopNavMenuEvent;
use modmore\Commerce\Events\Reports;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Reports\Addresses;
use modmore\Commerce\Reports\ReportInterface;
use modmore\Commerce\Dispatcher\EventDispatcher;

class Customers extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.customers';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.customers.description';
    }


    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_INIT_GENERATOR, array($this, 'loadPages'));
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_GET_MENU, array($this, 'loadMenuItem'));
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_REPORTS_GET_REPORTS, array($this, 'addReport'));
    }

    public function loadPages(GeneratorEvent $event)
    {
        $generator = $event->getGenerator();
        $generator->addPage('customers', '\modmore\Commerce\Admin\Modules\Customers\Registered');
        $generator->addPage('customers/guests', '\modmore\Commerce\Admin\Modules\Customers\Guests');
        $generator->addPage('customer', '\modmore\Commerce\Admin\Modules\Customers\Single');
    }

    public function loadMenuItem(TopNavMenuEvent $event)
    {
        $items = $event->getItems();

        $items = $this->insertInArray($items, ['customers' => [
            'name' => $this->adapter->lexicon('commerce.module.customers'),
            'key' => 'customers',
            'link' => $this->adapter->makeAdminUrl('customers'),
            'submenu' => [
                [
                    'name' => $this->adapter->lexicon('commerce.module.customers.registered'),
                    'key' => 'customers',
                    'icon' => 'icon icon-user',
                    'link' => $this->adapter->makeAdminUrl('customers')
                ],
                [
                    'name' => $this->adapter->lexicon('commerce.module.customers.guests'),
                    'key' => 'customers/guests',
                    'icon' => 'icon icon-user-secret',
                    'link' => $this->adapter->makeAdminUrl('customers/guests')
                ]
            ]
        ]], 2);

        $event->setItems($items);
    }

    public function addReport(Reports $event)
    {
        $event->addReport(new Addresses($this->commerce));
    }

    private function insertInArray($array, $values, $offset)
    {
        return array_slice($array, 0, $offset, true) + $values + array_slice($array, $offset, null, true);
    }
}
