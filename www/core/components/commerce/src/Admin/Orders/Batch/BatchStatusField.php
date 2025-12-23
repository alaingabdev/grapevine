<?php

namespace modmore\Commerce\Admin\Orders\Batch;

use modmore\Commerce\Admin\Widgets\Form\Field;

class BatchStatusField extends Field
{
    protected $data;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        if (array_key_exists('data', $options)) {
            $this->data = $options['data'];
        }
    }

    public function isValidValue($value)
    {
        return is_string($value);
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/orders/batch/batch_status_field.twig', [
            'field' => $this,
            'data' => $this->data
        ]);
    }
}
