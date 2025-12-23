<?php

namespace modmore\Commerce\Order\Field;

use modmore\Commerce\Exceptions\ViewException;

class Coupon extends AbstractField
{
    protected $id;
    protected $code;

    public function __construct(\Commerce $commerce, $name, $value)
    {
        parent::__construct($commerce, $name, $value);

        if (!is_array($value)) {
            $value = json_decode($value, true);
        }

        if (is_array($value)) {
            if (array_key_exists('code', $value)) {
                $this->code = (string)$value['code'];
            }
            if (array_key_exists('id', $value)) {
                $this->id = (string)$value['id'];
            }
        }
    }

    public function setCode($code)
    {
        $this->code = (string)$code;
    }
    public function setId($id)
    {
        $this->id = (int)$id;
    }

    public function getStoredValue()
    {
        return json_encode([
            'code' => $this->code,
            'id' => $this->id,
        ]);
    }

    public function renderForAdmin()
    {
        try {
            return $this->commerce->view()->render('admin/orders/fields/coupon.twig', [
                'code' => $this->code,
                'id' => $this->id,
            ]);
        } catch (ViewException $e) {
            return $this->code;
        }
    }

    public function renderForCustomer()
    {
        return $this->code;
    }

    /**
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }
}
