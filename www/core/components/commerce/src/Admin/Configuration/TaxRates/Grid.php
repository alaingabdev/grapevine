<?php

namespace modmore\Commerce\Admin\Configuration\TaxRates;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'tax-rates';
    public $defaultSort = 'key';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comTaxRate');

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->adapter->escape($this->defaultSort);
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comTaxRate', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comTaxRate[] $collection */
        $collection = $this->adapter->getCollection('comTaxRate', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('key', $this->adapter->lexicon('commerce.tax_rate_key'), true),
            new Column('name', $this->adapter->lexicon('commerce.name'), true),
            new Column('percentage', $this->adapter->lexicon('commerce.percentage'), true),
            new Column('total_taxed', $this->adapter->lexicon('commerce.tax_collected'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

//        $toolbar[] = [
//            'name' => 'add-tax-rate',
//            'title' => $this->adapter->lexicon('commerce.add_tax_rate'),
//            'type' => 'button',
//            'link' => $this->adapter->makeAdminUrl('configuration/taxrates/create'),
//            'button_class' => 'commerce-ajax-modal',
//            'icon_class' => 'plus',
//            'modal_title' => $this->adapter->lexicon('commerce.add_tax_rate'),
//            'position' => 'top',
//        ];

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => ((int)$options['limit'] === 10) ? '' : (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'four wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comTaxRate $taxRate)
    {
        $item = $taxRate->toArray();
        $item['actions'] = [];
        $item['percentage'] = $item['percentage_formatted'];

        $c = $this->adapter->newQuery('comOrderItemTax');
        $c->leftJoin('comOrderItem', 'OrderItem');
        $c->leftJoin('comOrder', 'Order', 'OrderItem.order = Order.id');
        $c->where([
            'tax_rate' => $item['id'],
            'Order.class_key:NOT IN' => ['comCartOrder', 'comCancelledOrder']
        ]);
//        $c->select($this->adapter->getSelectColumns('comOrderItemTax', 'comOrderItemTax', '', ['id', 'item', 'tax_rate']));
        $c->select([
            'SUM(comOrderItemTax.tax_amount) as total_tax_amount',
            'SUM(comOrderItemTax.taxed_amount) as total_taxed_amount',
        ]);
        $c->groupby('comOrderItemTax.tax_rate');

        $tax = $this->adapter->getObject('comOrderItemTax', $c);
        if ($tax) {
            $item['total_taxed'] = $this->commerce->formatValue($tax->get('total_tax_amount'), 'financial')
                . ' over ' .
                $this->commerce->formatValue($tax->get('total_taxed_amount'), 'financial');
        }

        return $item;
    }
}
