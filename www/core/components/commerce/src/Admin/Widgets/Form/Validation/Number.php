<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Services\I18n;

class Number extends Rule
{
    protected $min;
    protected $max;

    public function __construct($min = 0, $max = 0)
    {
        $this->min = $min;
        $this->max = $max;
    }

    /**
     * @param $value
     * @return bool|string
     */
    public function isValid($value)
    {
        if (!is_numeric($value)) {
            return 'commerce.validation.not_a_number';
        }
        $value = (float)$value;
        if ($value < $this->min) {
            return 'commerce.validation.too_low';
        }
        if ($this->max > 0 && $value > $this->max) {
            return 'commerce.validation.too_high';
        }
        return true;
    }
}
