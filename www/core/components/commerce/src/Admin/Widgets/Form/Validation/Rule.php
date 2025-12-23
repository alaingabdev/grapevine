<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Services\I18n;

abstract class Rule
{
    /**
     * @param $value
     * @return bool|string
     */
    abstract public function isValid($value);
}
