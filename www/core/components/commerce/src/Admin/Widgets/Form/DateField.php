<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class DateField extends Field
{
    public function isValidValue($value)
    {
        if (is_numeric($value) && $value !== 0) {
            return true;
        } elseif (strtotime($value . ' 12:00:00') !== 0) {
            return true;
        }
        return false;
    }

    public function setValue($value)
    {
        if (is_numeric($value)) {
            $this->value = date('Y-m-d', $value);
        } elseif (strtotime($value) !== 0) {
            $this->value = date('Y-m-d', strtotime($value));
        }
        return $this;
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/date.twig', ['field' => $this]);
    }
}
