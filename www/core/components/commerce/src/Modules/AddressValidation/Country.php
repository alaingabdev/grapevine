<?php

namespace modmore\Commerce\Modules\AddressValidation;

use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Events\AddressValidation;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Services\Countries;
use modmore\Commerce\Dispatcher\EventDispatcher;

class Country extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.address_validation.country';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.address_validation.country.description';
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
        $dispatcher->addListener(\Commerce::EVENT_ADDRESS_VALIDATE, [$this, 'validate'], 8);
    }

    /**
     * Makes sure that all specified required fields are availabl
     *
     * @param AddressValidation $event
     */
    public function validate(AddressValidation $event)
    {
        $address = $event->getAddress();

        $countryCode = strtoupper($address->get('country'));

        // Check if the country code is valid
        if (!Countries::isValidCountryCode($countryCode)) {
            $event->addFieldError('country', $this->adapter->lexicon('commerce.address_validation.invalid_country'));
            return;
        }

        // Get the country name.
        $countryName = Countries::getNameForCode($countryCode);

        // White list of allowed countries
        $allowedCountries = $this->getConfig('allowed_countries', '');
        $allowedCountries = strtoupper($allowedCountries);
        $allowedCountries = array_map('trim', !empty($allowedCountries) ? explode(',', $allowedCountries) : []);
        if ((count($allowedCountries) > 0) && !in_array($countryCode, $allowedCountries, true)) {
            $event->addMessage($this->adapter->lexicon('commerce.address_validation.country_not_allowed', ['country' => $countryName]));
            return;
        }

        // Blacklist of disallowed countries
        $disallowedCountries = $this->getConfig('disallowed_countries', '');
        $disallowedCountries = strtoupper($disallowedCountries);
        $disallowedCountries = array_map('trim', !empty($disallowedCountries) ? explode(',', $disallowedCountries) : []);
        if ((count($disallowedCountries) > 0) && in_array($countryCode, $disallowedCountries, true)) {
            $event->addMessage($this->adapter->lexicon('commerce.address_validation.country_not_allowed', ['country' => $countryName]));
            return;
        }
    }

    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[allowed_countries]',
            'label' => $this->adapter->lexicon('commerce.module.address_validation.country.allowed_countries'),
            'description' => $this->adapter->lexicon('commerce.module.address_validation.country.allowed_countries.description'),
            'value' => $module->getProperty('allowed_countries', '')
        ]);


        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[disallowed_countries]',
            'label' => $this->adapter->lexicon('commerce.module.address_validation.country.disallowed_countries'),
            'description' => $this->adapter->lexicon('commerce.module.address_validation.country.disallowed_countries.description'),
            'value' => $module->getProperty('disallowed_countries', '')
        ]);

        return $fields;
    }
}
