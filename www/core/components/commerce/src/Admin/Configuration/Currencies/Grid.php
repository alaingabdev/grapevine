<?php

namespace modmore\Commerce\Admin\Configuration\Currencies;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'currencies';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comCurrency');

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comCurrency', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comCurrency[] $collection */
        $collection = $this->adapter->getCollection('comCurrency', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('alpha_code', $this->adapter->lexicon('commerce.alpha_code'), true),
            new Column('example_format', $this->adapter->lexicon('commerce.example_format')),
            new Column('usage', $this->adapter->lexicon('commerce.currency_usage')),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-currency',
            'title' => $this->adapter->lexicon('commerce.add_currency'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/currencies/create'),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'plus',
            'modal_title' => $this->adapter->lexicon('commerce.find_currencies'),
            'position' => 'top',
        ];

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

    public function prepareItem(\comCurrency $currency)
    {
        $item = $currency->toArray();

        $updateUrl = $this->adapter->makeAdminUrl('configuration/currencies/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $this->encode($item['name']) . '</a>';

        $item['example_format'] = $currency->format(1234567);

        $item['usage'] = [];

        if ($currency->get('active')) {
            $item['usage'][] = $this->adapter->lexicon('commerce.used_for_product_pricing');
        }

        $isDefault = false;
        if ($this->adapter->getOption('commerce.currency') === $item['alpha_code']) {
            $isDefault = true;
            $item['usage'][] = $this->adapter->lexicon('commerce.system_default');
        }

        $c = $this->adapter->newQuery('modContextSetting');
        $c->where([
            'key' => 'commerce.currency',
            'value' => $item['alpha_code']
        ]);
        /** @var \modContextSetting $cc */
        foreach ($this->adapter->getIterator('modContextSetting', $c) as $cc) {
            $item['usage'][] = $cc->get('context_key');
        }
        $item['usage'] = implode(', ', $item['usage']);

        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setTitle($this->adapter->lexicon('commerce.edit_currency'))
            ->setUrl($updateUrl)
            ->setIcon('icon-edit');

        if (!$isDefault) {
            $item['actions'][] = (new Action())
                ->setTitle($this->adapter->lexicon('commerce.set_default_currency'))
                ->setUrl($this->adapter->makeAdminUrl('configuration/currencies/set_default', ['currency' => $item['id']]))
                ->setIcon('icon-link');
        }

        $item['actions'][] = (new Action())
            ->setTitle($this->adapter->lexicon('commerce.delete_currency'))
            ->setUrl($this->adapter->makeAdminUrl('configuration/currencies/delete', ['id' => $item['id']]))
            ->setIcon('icon-trash');

        return $item;
    }
}
