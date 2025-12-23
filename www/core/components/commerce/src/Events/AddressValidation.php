<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * The AddressValidation event is used for validating a provided customer address.
 *
 * @package modmore\Commerce\Events
 */
class AddressValidation extends Event
{
    /** @var \comOrderAddress  */
    protected $address;
    /** @var string */
    protected $type;

    /** @var AddressValidationError[] */
    protected $errors = array();
    /** @var string[] */
    protected $messages = array();

    /**
     * AddressValidation constructor.
     * @param \comOrderAddress $address
     * @param $type
     */
    public function __construct(\comOrderAddress $address, $type)
    {
        $this->address = $address;
        $this->type = $type;
    }

    /**
     * The comOrderAddress record to validate.
     *
     * @return \comOrderAddress
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * The type of address (billing, shipping etc)
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Add an error to a specific field of the address
     *
     * @param string $field
     * @param string $message
     */
    public function addFieldError($field, $message)
    {
        $this->errors[] = new AddressValidationError($field, $message);
    }

    /**
     * Add a general error message that will be shown on top of the checkout.
     *
     * @param string $message
     */
    public function addMessage($message)
    {
        $this->messages[] = $message;
    }

    /**
     * Checks if there are any errors (either field specific or general error messages)
     *
     * @return bool
     */
    public function hasAnyErrors()
    {
        return count($this->errors) > 0 || count($this->messages) > 0;
    }

    /**
     * Check if there are any field-specific error
     *
     * @return bool
     */
    public function hasFieldErrors()
    {
        return count($this->errors) > 0;
    }

    /**
     * Returns the field specific errors as AddressValidationError objects
     *
     * @return AddressValidationError[]
     */
    public function getFieldErrors()
    {
        return $this->errors;
    }

    /**
     * Checks if there are any general errors
     *
     * @return bool
     */
    public function hasMessages()
    {
        return count($this->messages) > 0;
    }

    /**
     * Returns an array of general error messages
     *
     * @return \string[]
     */
    public function getMessages()
    {
        return $this->messages;
    }
}
