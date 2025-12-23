<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups\Rules;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;
use modmore\Commerce\Taxes\RateProvider;

class Grid extends GridWidget
{
    public $key = 'tax-groups';
    public $title = '';
    public $defaultSort = 'priority';
    protected $rateProviders = [];


    public function setUp()
    {
        $this->rateProviders = RateProvider::getAvailableProviders($this->commerce);
        return $this;
    }

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comTaxRule');
        $c->where([
            'group' => (int)$this->getOption('group', 0),
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comTaxRule', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comTaxRule[] $collection */
        $collection = $this->adapter->getCollection('comTaxRule', $c);

        foreach ($collection as $paymentMethod) {
            $items[] = $this->prepareItem($paymentMethod);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('priority', $this->adapter->lexicon('commerce.priority'), true),
            new Column('conditions', $this->adapter->lexicon('commerce.conditions'), false, true),
            new Column('rate_provider', $this->adapter->lexicon('commerce.rate_provider'), false),
            new Column('rate_provider_options', $this->adapter->lexicon('commerce.rate_provider_options'), false, true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-tax-rule',
            'title' => $this->adapter->lexicon('commerce.add_tax_rule'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/tax_groups/rules/create', ['group' => (int)$this->getOption('group', 0)]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'payment',
            'modal_title' => $this->adapter->lexicon('commerce.add_tax_rule'),
            'position' => 'top',
        ];

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'four wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comTaxRule $taxRule)
    {
        $item = $taxRule->toArray();
        $item['conditions'] = [];

        $conditions = $taxRule->getConditions();
        foreach ($conditions as $condition) {
            $item['conditions'][] = $condition->getTextSummary();
        }
        $item['conditions'] = implode('<br>', $item['conditions']);

        if (array_key_exists($item['rate_provider'], $this->rateProviders)) {
            $item['rate_provider'] = $this->rateProviders[$item['rate_provider']];
        }

        $rpo = [];
        if (is_array($item['rate_provider_options'])) {
            foreach ($item['rate_provider_options'] as $key => $value) {
                $rpo[] = '<b>' . $this->encode($key) . ':</b> ' . $this->encode($value);
            }
        }
        $item['rate_provider_options'] = implode('<br>', $rpo);

        // Define the actions for the item
        $item['actions'] = [];

        $updateUrl = $this->adapter->makeAdminUrl('configuration/tax_groups/rules/update', ['group' => $item['group'], 'id' => $item['id']]);
        $item['actions'][] = (new Action())
            ->setUrl($updateUrl)
            ->setTitle($this->adapter->lexicon('commerce.edit_tax_rule'))
            ->setIcon('icon-edit');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/tax_groups/rules/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.delete_tax_rule'))
            ->setIcon('icon-trash');

        return $item;
    }
}
