<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'tax-groups';
    public $title = '';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comTaxGroup');
//        $c->where([
//            'removed' => false,
//        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comTaxGroup', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comTaxGroup[] $collection */
        $collection = $this->adapter->getCollection('comTaxGroup', $c);

        foreach ($collection as $paymentMethod) {
            $items[] = $this->prepareItem($paymentMethod);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('description', $this->adapter->lexicon('commerce.description'), true),
            new Column('active', $this->adapter->lexicon('commerce.active'), true),
            new Column('usage', $this->adapter->lexicon('commerce.used_for')),
            new Column('number_of_rules', $this->adapter->lexicon('commerce.number_of_rules')),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-tax-group',
            'title' => $this->adapter->lexicon('commerce.add_tax_group'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/tax_groups/create'),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'payment',
            'modal_title' => $this->adapter->lexicon('commerce.add_tax_group'),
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

    public function prepareItem(\comTaxGroup $taxGroup)
    {
        $item = $taxGroup->toArray();
        $item['number_of_rules'] = $this->adapter->getCount('comTaxRule', ['group' => $taxGroup->get('id')]);

        $updateUrl = $this->adapter->makeAdminUrl('configuration/tax_groups/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $item['name'] . '</a>';
        $item['name'] .= ' <nobr style="color: #6a6a6a;">(#' . $item['id'] . ')</nobr>';
        $item['active'] = $item['active'] ? $this->adapter->lexicon('commerce.active') : $this->adapter->lexicon('commerce.inactive');

        // Check where it's used
        $usage = [];
        $isDefault = false;
        if ($this->adapter->getOption('commerce.default_tax_group') == $taxGroup->get('id')) {
            $isDefault = true;
            $usage[] = $this->adapter->lexicon('commerce.system_default');
        }
        $c = $this->adapter->newQuery('modContextSetting');
        $c->where([
            'key' => 'commerce.default_tax_group',
            'value' => $taxGroup->get('id')
        ]);
        foreach ($this->adapter->getIterator('modContextSetting', $c) as $cc) {
            $usage[] = $cc->get('context_key');
        }
        $usage[] = $this->adapter->getCount('comProduct', ['tax_group' => $taxGroup->get('id'), 'removed' => false]) . ' ' . $this->adapter->lexicon('commerce.products');
        $item['usage'] = implode(', ', $usage);


        // Define the actions for the item
        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setUrl($updateUrl)
            ->setTitle($this->adapter->lexicon('commerce.edit_tax_group'))
            ->setModalTitle($this->adapter->lexicon('commerce.edit_tax_group') . ': ' . htmlentities($taxGroup->get('name'), ENT_QUOTES, 'UTF-8'))
            ->setIcon('icon-edit');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/tax_groups/rules', ['group' => $item['id']]))
            ->setModal(false)
            ->setTitle($this->adapter->lexicon('commerce.manage_tax_rules'))
            ->setIcon('icon-edit');

        if (!$isDefault) {
            $item['actions'][] = (new Action())
                ->setUrl($this->adapter->makeAdminUrl('configuration/tax_groups/set_default', ['tax_group' => $item['id']]))
                ->setTitle($this->adapter->lexicon('commerce.set_default_tax_group'))
                ->setIcon('icon-link');
        }

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/tax_groups/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.delete_tax_group'))
            ->setIcon('icon-trash');

        return $item;
    }
}
