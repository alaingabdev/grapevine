<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class DateTimeField extends Field
{
    public function isValidValue($value)
    {
        if (is_numeric($value) && $value !== 0) {
            return true;
        } elseif ($this->isValidArrayValue($value)) {
            return true;
        } elseif (strtotime($value) !== 0) {
            return true;
        }
        return false;
    }

    public function setValue($value)
    {
        if (is_numeric($value)) {
            $this->value = $value;
        } elseif ($this->isValidArrayValue($value)) {
            $this->value = strtotime($value['date'] . ' ' . $value['time']);
        } elseif (!is_array($value) && strtotime($value) !== 0) {
            $this->value = strtotime($value);
        }
        return $this;
    }

    public function getDateValue()
    {
        $value = (int)$this->getValue();
        return $value !== 0 ? date('Y-m-d', $value) : '';
    }

    public function getTimeValue()
    {
        $value = (int)$this->getValue();
        return $value !== 0 ? date('H:i', $value) : '08:00';
    }

    public function getDateTimeValue()
    {
        return date('Y-m-d H:i', $this->getValue());
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/datetime.twig', ['field' => $this]);
    }

    public function isValidArrayValue($value)
    {
        return is_array($value) &&
            array_key_exists('date', $value) && !empty($value['date']) && strtotime($value['date'] . ' 21:59:00') !== 0 &&
            array_key_exists('time', $value) && !empty($value['time']) && strtotime('2017-01-20 ' . $value['time']) !== 0 &&
            strtotime($value['date'] . ' ' . $value['time']) !== 0;
    }
}
