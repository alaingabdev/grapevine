<?php

namespace modmore\Commerce\Order\Field;

use modmore\Commerce\Exceptions\ViewException;

abstract class AbstractField implements FieldInterface
{
    protected $commerce;
    protected $name;
    protected $value;

    public function __construct(\Commerce $commerce, $name, $value)
    {
        $this->commerce = $commerce;
        $this->value = $value;
        $this->name = $name;
    }

    public function renderForAdmin()
    {
        try {
            return $this->commerce->view()->render('admin/orders/fields/text.twig', [
                'name' => $this->name,
                'value' => $this->value,
            ]);
        } catch (ViewException $e) {
            return $this->name . ': ' . $this->value;
        }
    }

    public function renderForCustomer()
    {
        return $this->value;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getStoredValue()
    {
        return $this->value;
    }
}
