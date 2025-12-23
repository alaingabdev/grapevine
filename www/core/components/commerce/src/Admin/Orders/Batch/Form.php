<?php

namespace modmore\Commerce\Admin\Orders\Batch;

use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\FormWidget;

class Form extends FormWidget
{
    protected $classKey = 'comStatus';
    public $key = 'batch-status-form';
    public $title = '';
    protected $data;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        if (array_key_exists('data', $options)) {
            $this->data = $options['data'];
        }
    }

    public function getFields(array $options = [])
    {
        $fields = [];
        $fields[] = new BatchStatusField($this->commerce, [
            'data' => $this->data
        ]);

        return $fields;
    }

    public function getFormAction(array $options = [])
    {
        return $this->adapter->makeAdminUrl('orders/batch/status_change', ['confirmed' => true]);
    }
}
