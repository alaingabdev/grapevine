<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Addresses extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.addresses');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.addresses.description');
    }

    public function getGroup()
    {
        return 'orders';
    }

    public function getOptions()
    {
        return [];
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('user', $this->adapter->lexicon('commerce.user'), true);
        $headers[] = new Header('class_key', $this->adapter->lexicon('commerce.class_key'), true);
        $headers[] = new Header('order_reference', $this->adapter->lexicon('commerce.order'), true);
        $headers[] = new Header('type', $this->adapter->lexicon('commerce.address_type'), true);
        $headers[] = new Header('fullname', $this->adapter->lexicon('commerce.name'), true);
        $headers[] = new Header('firstname', $this->adapter->lexicon('commerce.address.firstname'), true);
        $headers[] = new Header('lastname', $this->adapter->lexicon('commerce.address.lastname'), true);
        $headers[] = new Header('email', $this->adapter->lexicon('commerce.address.email'), false);
        $headers[] = new Header('address1', $this->adapter->lexicon('commerce.address'), true);
        $headers[] = new Header('address2', $this->adapter->lexicon('commerce.address.address2'), true);
        $headers[] = new Header('address3', $this->adapter->lexicon('commerce.address.address3'), true);
        $headers[] = new Header('zip', $this->adapter->lexicon('commerce.address.zip'), false);
        $headers[] = new Header('city', $this->adapter->lexicon('commerce.address.city'), false);
        $headers[] = new Header('state', $this->adapter->lexicon('commerce.address.state'), false);
        $headers[] = new Header('country', $this->adapter->lexicon('commerce.address.country'), false);
        $headers[] = new Header('phone', $this->adapter->lexicon('commerce.address.phone'), false);
        $headers[] = new Header('mobile', $this->adapter->lexicon('commerce.address.mobile'), false);
        $headers[] = new Header('notes', $this->adapter->lexicon('commerce.address.notes'), false);
        $headers[] = new Header('properties', $this->adapter->lexicon('commerce.properties'), false);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $types = [\comProcessingOrder::class, \comCompletedOrder::class];
        $c = $this->adapter->newQuery('comOrderAddress');
        $c->innerJoin('comOrder', 'Order');
        $c->where([
            'Order.test' => $this->commerce->isTestMode(),
            'Order.class_key:IN' => $types
        ]);
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'comOrderAddress'));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'test', 'class_key', 'reference']));
        /** @var \comAddress $address */
        foreach ($this->adapter->getIterator('comOrderAddress', $c) as $address) {
            $ta = $address->toArray();
            $rows[] = new Row($ta);
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        return [];
    }
}
