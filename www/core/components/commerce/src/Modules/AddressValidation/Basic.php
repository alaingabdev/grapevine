<?php

namespace modmore\Commerce\Modules\AddressValidation;

use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Events\AddressValidation;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Services\Countries;
use modmore\Commerce\Dispatcher\EventDispatcher;

class Basic extends BaseModule
{
    protected $_errorCount = 0;

    public function getName()
    {
        return 'commerce.module.address_validation.basic';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.address_validation.basic.description';
    }

    /**
     * Initialise the module. Register to events on the EventDispatcher, load module-specific packages (via
     * $this->adapter->loadPackage), and do whatever initialisation you need to do when your module is enabled.
     *
     * This method is only called if the module is enabled in the current mode (test or live).
     *
     * @param EventDispatcher $dispatcher
     * @return void
     */
    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'processEvent'));
        $dispatcher->addListener(\Commerce::EVENT_ADDRESS_VALIDATE, [$this, 'validate'], 10);
    }

    /**
     * Add placeholder so address fields can be marked as required in templates
     *
     * @param \modmore\Commerce\Events\Checkout $event
     */
    public function processEvent(\modmore\Commerce\Events\Checkout $event)
    {
        // Get the step so we can set placeholders
        $step = $event->getStep();

        $requiredFields = $this->getConfig('required_fields', 'fullname, address1, zip, city, state, country, email');
        $requiredFields = array_map('trim', explode(',', $requiredFields));
        $step->setPlaceholder('required_address_fields', $requiredFields);
    }

    /**
     * Makes sure that all specified required fields are available
     *
     * @param AddressValidation $event
     */
    public function validate(AddressValidation $event)
    {
        $this->_errorCount = 0;
        $address = $event->getAddress();
        $requiredFields = $this->getConfig('required_fields', 'fullname, address1, zip, city, state, country, email');
        $requiredFields = array_map('trim', explode(',', $requiredFields));

        foreach ($requiredFields as $field) {
            // Use getProperty() if the prefix for the field is 'properties.'
            if (substr($field, 0, 11) === 'properties.') {
                $parts = explode('.', $field);
                $value = $address->getProperty($parts[1]);
                // Remove the properties prefix from the field for compatability with logging field errors.
                $field = $parts[1];
            } else {
                $value = $address->get($field);
            }

            if (empty($value)) {
                $this->_errorCount++;
                $event->addFieldError($field, $this->adapter->lexicon('commerce.address_validation.field_required'));
            } else {
                $this->validateField($field, $value, $event);
            }
        }

        if ($this->_errorCount > 0) {
            $event->addMessage($this->adapter->lexicon('commerce.address_validation.form_has_errors', ['type' => $this->adapter->lexicon('commerce.' . $event->getType() . '_address')]));
        }
    }

    /**
     * Validates a single field value, with specific validation rules for specific field names.
     *
     * - email is verified to be a proper email address using php's filter_var
     *
     * @param string $field
     * @param mixed $value
     * @param AddressValidation $event
     */
    public function validateField($field, $value, AddressValidation $event)
    {
        switch ($field) {
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->_errorCount++;
                    $event->addFieldError($field, $this->adapter->lexicon('commerce.address_validation.invalid_email'));
                }
                break;

            case 'country':
                if (!Countries::isValidCountryCode($value)) {
                    $event->addFieldError($field, $this->adapter->lexicon('commerce.address_validation.invalid_country'));
                    $this->_errorCount++;
                }
                break;
        }
    }


    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[required_fields]',
            'label' => $this->adapter->lexicon('commerce.module.address_validation.required_fields'),
            'description' => $this->adapter->lexicon('commerce.module.address_validation.required_fields.description'),
            'value' => $module->getProperty('required_fields', 'fullname, address1, zip, city, state, country, email')
        ]);

        return $fields;
    }
}
