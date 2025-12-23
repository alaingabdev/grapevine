<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Services\I18n;

class Length extends Rule
{
    protected $minLength;
    protected $maxLength;

    /**
     * @param int $minLength
     * @param int $maxLength
     */
    public function __construct(int $minLength = 0, int $maxLength = 0)
    {
        $this->minLength = $minLength;
        $this->maxLength = $maxLength;
    }

    /**
     * @param $value
     * @return bool
     */
    public function isValid($value)
    {
        $length = mb_strlen($value);

        if (($this->minLength > 0) && $length < $this->minLength) {
            return 'commerce.validation.too_short';
        }

        // Check if max length validation is set
        // Validate non-translatable and translatable primary
        if (($this->maxLength > 0) && $length > $this->maxLength) {
            return 'commerce.validation.too_long';
        }

        return true;
    }
}
