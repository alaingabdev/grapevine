<?php

namespace modmore\Commerce\Admin\Order\Log;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'order-log';
    public $defaultSort = 'created_on';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comOrderLog');
        $c->leftJoin('modUser', 'ActionBy');
        $c->select($this->adapter->getSelectColumns('comOrderLog', 'comOrderLog'));
        $c->select($this->adapter->getSelectColumns('modUser', 'ActionBy', 'action_by_', ['id', 'username']));
        $c->where([
            'order' => (int)$this->getOption('order', 0)
        ]);
        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);


        $count = $this->adapter->getCount('comOrderLog', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comOrderLog[] $collection */
        $collection = $this->adapter->getCollection('comOrderLog', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('created_on', $this->adapter->lexicon('commerce.created_on'), true),
            new Column('action_by', $this->adapter->lexicon('commerce.log.action_by'), true),
            new Column('message', $this->adapter->lexicon('commerce.log.message'), true),
            new Column('public', $this->adapter->lexicon('commerce.log.public'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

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

    public function prepareItem(\comOrderLog $message)
    {
        $item = $message->toArray();
        $item['created_on'] = date('Y-m-d H:i:s', $item['created_on']);
        $item['message'] = $this->adapter->lexicon($item['message'], $this->getEscapedProperties($message->getProperties()));
        $item['public'] = $item['public'] ? $this->adapter->lexicon('yes') : $this->adapter->lexicon('no');
        $item['action_by'] = $item['action_by'] > 0 ? $this->encode($item['action_by_username']) . ' (' . $item['action_by'] . ')' : '';
        return $item;
    }

    private function getEscapedProperties(array $props)
    {
        $return = [];
        foreach ($props as $key => $value) {
            $return[$key] = is_array($value) ? $this->getEscapedProperties($value) : $this->encode($value);
        }
        return $return;
    }
}
