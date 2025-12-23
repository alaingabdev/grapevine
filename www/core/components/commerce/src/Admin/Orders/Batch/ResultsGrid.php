<?php

namespace modmore\Commerce\Admin\Orders\Batch;

use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class ResultsGrid extends GridWidget
{
    public $key = 'batch-status-changes';
    public $title = '';
    public $defaultSortDir = 'DESC';

    public function getItems(array $options = []): array
    {
        return $this->getOption('results');
    }

    public function getColumns(array $options = []): array
    {
        return [
            new Column('id', $this->adapter->lexicon('commerce.order_id'), true, false),
            new Column('status', $this->adapter->lexicon('commerce.status'), true),
            new Column('from', $this->adapter->lexicon('commerce.batch_action.status.from'), true),
            new Column('to', $this->adapter->lexicon('commerce.batch_action.status.to'), true),
            new Column('message', $this->adapter->lexicon('commerce.batch_action.message'), true),
        ];
    }

    public function getTopToolbar(array $options = []): array
    {
        return [];
    }
}
