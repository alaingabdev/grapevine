<?php

namespace modmore\Commerce\Events;

class AddressValidationError
{
    protected $field = '';
    protected $message = '';

    /**
     * Create a new validation error object.
     *
     * @param string $field
     * @param string $message
     */
    public function __construct($field, $message)
    {
        $this->field = $field;
        $this->message = $message;
    }

    /**
     * Return the field name this error applies to
     *
     * @return string
     */
    public function getField()
    {
        return $this->field;
    }

    /**
     * Return the error message
     *
     * @return string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Returns an array with both the field and the message
     *
     * @return array
     */
    public function toArray()
    {
        return [
            'field' => $this->field,
            'message' => $this->message,
        ];
    }
}
