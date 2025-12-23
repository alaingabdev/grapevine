<?php

namespace modmore\Commerce\Taxes;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\TextField;

class EUVat extends RateProvider
{
    protected $rates = [];
    protected $isoEuCountries = ['BE', 'BG', 'CZ', 'DK', 'DE', 'EE', /*'EL' is not iso */ 'GR', 'ES', 'FR', 'HR', 'IE', 'IT', 'CY', 'LV', 'LT', 'LU', 'HU', 'MT', 'NL', 'AT', 'PL', 'PT', 'RO', 'SI', 'SK', 'FI', 'SE', /* 'UK' is not iso ,*/ 'GB' ];

    public function getModelFields(\comTaxRule $rule)
    {
        $fields = [];

        $options = $rule->get('rate_provider_options');
        if (!is_array($options)) {
            $options = [];
        }

        $fields[] = new TextField($this->commerce, [
            'name' => 'rate_provider_options[applied_rate]',
            'label' => $this->adapter->lexicon('commerce.euvat.applied_rate'),
            'description' => $this->adapter->lexicon('commerce.euvat.applied_rate.description'),
            'default' => 'standard',
            'value' => array_key_exists('applied_rate', $options) ? $options['applied_rate'] : null,
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'rate_provider_options[use_country]',
            'label' => $this->adapter->lexicon('commerce.euvat.use_country'),
            'description' => $this->adapter->lexicon('commerce.euvat.use_country.description'),
            'value' => array_key_exists('use_country', $options) ? $options['use_country'] : null,
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'rate_provider_options[use_reverse_charge]',
            'label' => $this->adapter->lexicon('commerce.euvat.use_reverse_charge'),
            'description' => $this->adapter->lexicon('commerce.euvat.use_reverse_charge.description'),
            'value' => array_key_exists('use_reverse_charge', $options) ? $options['use_reverse_charge'] : null,
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'rate_provider_options[reverse_charge_exceptions]',
            'label' => $this->adapter->lexicon('commerce.euvat.reverse_charge_exceptions'),
            'description' => $this->adapter->lexicon('commerce.euvat.reverse_charge_exceptions.description'),
            'value' => array_key_exists('reverse_charge_exceptions', $options) ? $options['reverse_charge_exceptions'] : null,
        ]);


        return $fields;
    }

    /**
     * @return \comTaxRate[]
     */
    public function determine()
    {
        $countryCode = $this->determineCustomerCountry();
        if ($rates = $this->getRatesForCountry($countryCode)) {
            // Check if the reverse charge is to be used
            // This is a mechanism where a business customer is not charged VAT if they hold a valid EU VAT registration
            // but instead they are to pay VAT over the purchase in their home country
            if (true === $this->useReverseCharge($countryCode)) {
                return [$this->getReverseChargeRate()];
            }

            $rate = $this->getAvailableRateKey($rates, $this->getOption('applied_rate', 'reduced,standard'));
            if ($rate === false) {
                return [];
            }

            $country = $this->getCountryName($countryCode);

            $taxRate = $this->getTaxRateObject($countryCode, $country, $rate, $rates[$rate]);
            return [$taxRate];
        }
        return [];
    }

    public function determineCustomerCountry()
    {
        $fixedCountry = $this->getOption('use_country', '');
        if ($fixedCountry !== '') {
            return strtoupper($fixedCountry);
        }

        $country = false;
        if ($this->address instanceof \comOrderAddress) {
            $country = $this->address->get('country');
        }

        if (empty($country) && $this->order instanceof \comOrder) {
            $expected = $this->order->getExpectedAddress();
            if ($expected instanceof \comOrderAddress) {
                $country = $expected->get('country');
            }
        }

        if (is_string($country)) {
            $country = strtoupper($country);
        }

        return $country;
    }

    public function getRatesForCountry($country)
    {
        if (count($this->rates) === 0) {
            $this->rates = $this->getRates();
        }

        if (array_key_exists($country, $this->rates)) {
            return $this->rates[$country];
        }

        return false;
    }

    public function getRates()
    {
        $pool = $this->adapter->getCacheService('commerce_taxes');
        $item = $pool->getItem('euvat');
        if ($item->isHit()) {
            $rates = $item->get();
            if (is_array($rates) && count($rates) > 0) {
                return $rates;
            }
        }

        $rates = $this->getRatesFromJsonVat();
        if ($rates === false || count($rates) === 0) {
            return [];
        }

        $item->set($rates);
        $item->expiresAfter(12 * 60 * 60);
        if (!$pool->save($item)) {
            $this->adapter->log(1, 'Unable to write cache rates to cache ' . $item->getKey(), '', __METHOD__, __FILE__, __LINE__);
        }
        return $rates;
    }

    /**
     * @return array
     */
    public function getRatesFromJsonVat()
    {
        $client = new Client();
        try {
            $url = 'https://euvat.modxcommerce.com/';
            $res = $client->get($url, [
                'connect_timeout' => 2,
                'timeout' => 5
            ]);
        } catch (RequestException $e) {
            $this->adapter->log(1, '[Commerce EUVat] Could not load EU VAT Rates from ' . $url . ' with message ' . $e->getMessage());
            return [];
        }

        if ($res->getStatusCode() === 200) {
            $rates = $res->getBody()->getContents();
            $rates = json_decode($rates, true);
            if (is_array($rates) && array_key_exists('rates', $rates)) {
                return $rates['rates'];
            }
        }

        $this->adapter->log(1, '[Commerce EUVat] Unable to retrieve EU VAT Rates from ' . $url . ', got status code ' . $res->getStatusCode());
        return [];
    }

    /**
     * @param array $countryRates
     * @param $rate
     * @return bool|\stdClass
     */
    public function getAvailableRateKey(array $countryRates, $rate)
    {
        $rates = array_map('trim', explode(',', $rate));
        foreach ($rates as $key) {
            if (array_key_exists($key, $countryRates)) {
                return $key;
            }
            if (array_key_exists($key . '1', $countryRates)) {
                return $key . '1';
            }
        }
        return false;
    }

    public function getTaxRateObject($countryCode, $country, $rate, $percentage)
    {
        $key = 'VAT-' . $countryCode . '-' . $rate;
        /** @var \comTaxRate $taxRate */
        $taxRate = $this->adapter->getObject('comTaxRate', array(
            'key' => $key,
            'rate_provider' => __CLASS__,
            'percentage' => $percentage,
        ));

        if (!$taxRate) {
            $taxRate = $this->adapter->newObject('comTaxRate', array(
                'key' => $key,
                'rate_provider' => __CLASS__,
                'percentage' => $percentage,
            ));
        }

        $name = $this->adapter->lexicon('commerce.module.euvat.vat_rate_name', [
            'countryCode' => $countryCode,
            'country' => $country,
            'rate' => $this->adapter->lexicon('commerce.euvat.applied_rate.' . $rate)
        ]);
        $taxRate->set('name', $name);

        // Copy the translation to the current language
        if ($lang = $this->commerce->i18n()->active()) {
            $taxRate->setTranslation('name', $lang, $name);
        }

        $taxRate->save();
        return $taxRate;
    }

    /**
     * Checks if the reverse charge mechanism should be used
     *
     * @param string $country
     * @return bool
     */
    public function useReverseCharge($country)
    {
        // Check if the reverse charge option is enabled
        $use = (bool)$this->getOption('use_reverse_charge', false);
        if (!$use) {
            return 'disabled';
        }

        // Return early if we're not in a EU country, as reverse charge is only for within the EU
        if (!in_array($country, $this->isoEuCountries, true)) {
            return 'not-in-eu';
        }

        // Check if the country is an exception to the reverse charge mechanism
        $exceptions = $this->getOption('reverse_charge_exceptions', '');
        $exceptions = array_map('trim', explode(',', strtoupper($exceptions)));
        if (in_array($country, $exceptions, true)) {
            return 'exception';
        }

        // Check if we have an order (mostly to protect against incorrect calls to the rate provider)
        if (!$this->order) {
            return 'no-order';
        }

        // Grab the current (or expected) address from the order
        $address = $this->order->hasAddress() ? $this->order->getBillingAddress() : $this->order->getExpectedAddress();
        if (!$address) {
            return 'no-address';
        }

        // Check if the EU VAT Registration module marked the address has having a valid registration
        if ($address->getProperty('vat_registration_valid', false)) {
            return true;
        }
        return 'not-applicable';
    }

    /**
     * Returns a tax rate for a reverse charge
     *
     * @return \comTaxRate
     */
    public function getReverseChargeRate()
    {
        $key = 'EU-REVERSE-CHARGE';
        /** @var \comTaxRate $taxRate */
        $taxRate = $this->adapter->getObject('comTaxRate', array(
            'key' => $key,
            'rate_provider' => __CLASS__,
            'percentage' => 0.00,
        ));

        if (!$taxRate) {
            $taxRate = $this->adapter->newObject('comTaxRate', array(
                'key' => $key,
                'rate_provider' => __CLASS__,
                'percentage' => 0.00,
                'name' => $this->adapter->lexicon('commerce.euvat.reverse_charge'),
            ));
            $taxRate->save();
        }
        return $taxRate;
    }

    /**
     * Gets the name of the country based on its country code
     *
     * @param string $countryCode
     * @return string
     */
    public function getCountryName($countryCode)
    {
        return $this->commerce->getCountryName($countryCode);
    }
}
