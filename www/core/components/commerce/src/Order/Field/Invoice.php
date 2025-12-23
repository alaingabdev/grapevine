<?php

namespace modmore\Commerce\Order\Field;

use modmore\Commerce\Exceptions\ViewException;

class Invoice extends AbstractField
{
    protected $id;
    protected $reference;

    public function __construct(\Commerce $commerce, $name, $value)
    {
        parent::__construct($commerce, $name, $value);

        if (!is_array($value)) {
            $value = json_decode($value, true);
        }

        if (is_array($value)) {
            if (array_key_exists('reference', $value)) {
                $this->reference = (string)$value['reference'];
            }
            if (array_key_exists('id', $value)) {
                $this->id = (int)$value['id'];
            }
        }
    }

    public function setReference($code)
    {
        $this->reference = (string)$code;
    }
    public function setId($id)
    {
        $this->id = (int)$id;
    }

    public function getStoredValue()
    {
        return json_encode([
            'reference' => $this->reference,
            'id' => $this->id,
        ]);
    }

    public function renderForAdmin()
    {
        try {
            return $this->commerce->view()->render('admin/orders/fields/invoice.twig', [
                'reference' => $this->reference,
                'id' => $this->id,
            ]);
        } catch (ViewException $e) {
            return $this->reference;
        }
    }

    public function renderForCustomer()
    {
        return $this->reference;
    }

    /**
     * @return string
     */
    public function getReference()
    {
        return $this->reference;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }
}
