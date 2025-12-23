<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Services\I18n;

class Enum extends Rule
{
    protected $acceptedValues;

    public function __construct(array $acceptedValues)
    {
        $this->acceptedValues = $acceptedValues;
    }

    /**
     * @param $value
     * @return bool|string
     */
    public function isValid($value)
    {
        if (!in_array($value, $this->acceptedValues, true)) {
            return 'commerce.validation.value_not_allowed';
        }
        return true;
    }
}
