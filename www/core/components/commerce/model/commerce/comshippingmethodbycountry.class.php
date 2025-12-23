<?php

use modmore\Commerce\Services\Countries;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comShippingMethodByCountry extends comShippingMethod
{
    public function getPriceForShipment(comOrderShipment $shipment)
    {
        $order = $shipment->getOrder();
        if (!$order) {
            return parent::getPriceForShipment($shipment);
        }

        $address = $order->getShippingAddress();
        if (!$address) {
            $address = $order->getExpectedAddress();
        }
        if (!$address) {
            return parent::getPriceForShipment($shipment);
        }

        // Normalise the country to uppercase
        $country = strtoupper(trim($address->get('country')));

        // If we don't have a country, use the default price calculation
        if (empty($country)) {
            return parent::getPriceForShipment($shipment);
        }

        // Get the countries definition
        $definition = $this->getProperty('countries', []);
        if (!is_array($definition)) {
            $definition = json_decode($definition, true);
        }
        if (is_array($definition)) {
            foreach ($definition as $def) {
                // Compare the list of countries to the customer country
                $countries = $def['countries'];
                if (Countries::isAcceptedCountry($country, $countries)) {
                    return (int)$def['price'];
                }
            }
        }

        // Fallback to the default if the specified country isn't in the list
        return parent::getPriceForShipment($shipment);
    }

    public function getModelFields()
    {
        $fields = [];
        $fields[] = new \modmore\Commerce\Admin\Widgets\Form\CountryPriceField($this->commerce, [
            'label' => 'Countries',
            'name' => 'properties[countries]',
            'value' => $this->getProperty('countries'),
        ]);

        return $fields;
    }
}
