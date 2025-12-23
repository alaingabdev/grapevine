<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Services\I18n;

class Required extends Rule
{
    /**
     * @param $value
     * @return bool|string
     */
    public function isValid($value)
    {
        $msg = 'commerce.validation.required';

        if (empty($value)) {
            return $msg;
        }

        return true;
    }
}
