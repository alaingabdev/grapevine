<?php

namespace modmore\Commerce\Admin\Configuration\Modules;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'modules';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comModule');

        if (array_key_exists('search', $options) && strlen($options['search']) > 0) {
            $c->where([
                'name:LIKE' => '%' . $options['search'] . '%',
                'OR:class_name:LIKE' => '%' . $options['search'] . '%',
            ]);
        }

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);


        $count = $this->adapter->getCount('comModule', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comModule[] $collection */
        $collection = $this->adapter->getCollection('comModule', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('author', $this->adapter->lexicon('commerce.author'), true),
            new Column('enabled_in', $this->adapter->lexicon('commerce.enabled_in')),
            new Column('class_name', $this->adapter->lexicon('commerce.class'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

//        $toolbar[] = [
//            'name' => 'find-modules',
//            'title' => $this->adapter->lexicon('commerce.find_modules'),
//            'type' => 'button',
//            'link' => $this->adapter->makeAdminUrl('configuration/modules/find'),
//            'button_class' => '',
//            'icon_class' => 'puzzle',
//            'modal_title' => $this->adapter->lexicon('commerce.find_modules'),
//            'position' => 'top',
//

        $toolbar[] = [
            'name' => 'search',
            'title' => $this->adapter->lexicon('commerce.search_by_name'),
            'type' => 'textfield',
            'value' => array_key_exists('search', $options) ? (string)$options['search'] : '',
            'position' => 'top',
            'width' => 'three wide',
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

    public function prepareItem(\comModule $module)
    {
        $item = $module->toArray();

        $updateUrl = $this->adapter->makeAdminUrl('configuration/modules/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $this->encode($this->adapter->lexicon($item['name'])) . '</a>';

        if (!empty($item['error'])) {
            $item['name'] = '<i class="red icon icon-warning" aria-label="Warning"></i> ' . $item['name'];
        }

        $enabledIn = [];
        if ($item['enabled_in_test']) {
            $enabledIn[] = $this->adapter->lexicon('commerce.test');
        }
        if ($item['enabled_in_live']) {
            $enabledIn[] = $this->adapter->lexicon('commerce.live');
        }
        $enabledIn = implode(', ', $enabledIn);
        $item['enabled_in'] = $enabledIn;
        return $item;
    }
}
