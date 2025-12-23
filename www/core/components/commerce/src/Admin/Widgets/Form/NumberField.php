<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class NumberField extends TextField
{
    public function isValidValue($value)
    {
        return is_numeric($value);
    }

    public function setValue($value)
    {
        if ($this->isValidValue($value)) {
            $this->value = (float)$value;
        }
        return $this;
    }

    public function setDefault($default)
    {
        $this->default = (float)$default;
        return $this;
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/number.twig', ['field' => $this]);
    }

    public function getValue()
    {
        $val = parent::getValue();
        if (is_float($val)) {
            $s = number_format($val, 7, '.', '');
            $s = rtrim($s, '0');
            $s = rtrim($s, '.');
            return $s;
        }
        return $val;
    }
}
