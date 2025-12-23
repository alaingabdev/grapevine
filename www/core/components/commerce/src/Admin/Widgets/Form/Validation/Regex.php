<?php

namespace modmore\Commerce\Admin\Widgets\Form\Validation;

use modmore\Commerce\Services\I18n;

class Regex extends Rule
{
    protected $pattern;
    protected $errorString = 'commerce.validation.value_not_allowed';

    public function __construct($pattern, $errorString = '')
    {
        // validate the pattern
        if (@preg_match($pattern, 'just a random string for testing') === false) {
            throw new \Exception('Invalid regex pattern provided to ' . get_class());
        }
        $this->pattern = $pattern;

        if (!empty($errorString)) {
            $this->errorString = $errorString;
        }
    }

    /**
     * @param $value
     * @return bool|string
     */
    public function isValid($value)
    {
        if (!preg_match($this->pattern, $value)) {
            return $this->errorString;
        }
        return true;
    }
}
