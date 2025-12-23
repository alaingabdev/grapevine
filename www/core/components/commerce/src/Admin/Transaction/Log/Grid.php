<?php

namespace modmore\Commerce\Admin\Transaction\Log;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'transaction-log';
    public $defaultSort = 'created_on';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comTransactionLog');
        $c->where([
            'transaction' => (int)$this->getOption('transaction', 0)
        ]);
        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'ASC' ? 'ASC' : 'DESC';
        $c->sortby($sortby, $sortdir);
        $c->sortby('id', $sortdir);

        $count = $this->adapter->getCount('comTransactionLog', $c);
        $this->setTotalCount($count);
        $c->limit($options['limit'], $options['start']);

        /** @var \comTransactionLog[] $collection */
        $collection = $this->adapter->getCollection('comTransactionLog', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('created_on', $this->adapter->lexicon('commerce.created_on'), true),
            new Column('message', $this->adapter->lexicon('commerce.log.message'), false),
            new Column('source', $this->adapter->lexicon('commerce.transactionlog.source'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        return [];
    }

    public function prepareItem(\comTransactionLog $log)
    {
        $item = $log->toArray();
        $item['created_on'] = $item['created_on_formatted'];
        $item['source'] = $this->adapter->lexicon('commerce.transactionlog.source_' . $item['source']);

        return $item;
    }
}
