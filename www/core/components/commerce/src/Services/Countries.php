<?php

namespace modmore\Commerce\Services;

use CommerceGuys\Addressing\Country\Country;
use CommerceGuys\Addressing\Country\CountryRepository;
use CommerceGuys\Addressing\Exception\UnknownCountryException;

final class Countries
{
    private static $locale = 'en_US';

    /**
     * @var CountryRepository|null
     */
    private static $repository;

    /**
     * Sets the locale to be used by the service.
     *
     * @param string $locale
     * @return string The previous locale
     */
    public static function setLocale($locale)
    {
        $oldLocale = static::$locale;
        static::$locale = $locale;
        return $oldLocale;
    }

    /**
     * Returns boolean true or false to indicate if a country code is valid.
     *
     * @param string $code
     * @return bool
     */
    public static function isValidCountryCode($code)
    {
        try {
            static::getRepository()->get($code, static::$locale);
            return true;
        } catch (UnknownCountryException $e) {
            return false;
        }
    }

    /**
     * Returns the name of the country that the code was provided for, or false if the code is invalid.
     *
     * @param string $code
     * @return string|false
     */
    public static function getNameForCode($code)
    {
        try {
            $country = static::getRepository()->get($code, static::$locale);
            return $country->getName();
        } catch (UnknownCountryException $e) {
            return false;
        }
    }

    /**
     * Returns information about the provided country in the form of an array (or false if the code is invalid).
     *
     * The array contains keys:
     * - code
     * - name
     * - numeric_code
     * - alpha3_code
     *
     * @param string $code
     * @return array|false
     */
    public static function get($code)
    {
        try {
            $country = static::getRepository()->get($code, static::$locale);
            return static::countryToArray($country);
        } catch (UnknownCountryException $e) {
            return false;
        }
    }

    /**
     * Returns an array of countries, optionally filtered by the country codes provided in $excludes.
     *
     * @param array $excludes
     * @return array[]
     */
    public static function getList(array $excludes = [])
    {
        $output = array();
        $countries = static::getRepository()->getAll(static::$locale);

        /** @var Country $country */
        foreach ($countries as $code => $country) {
            // Skip excludes
            if (in_array($code, $excludes, true)) {
                continue;
            }

            $output[$code] = static::countryToArray($country);
        }

        return $output;
    }

    /**
     * @return CountryRepository
     */
    private static function getRepository()
    {
        if (!static::$repository) {
            static::$repository = new CountryRepository();
        }
        return static::$repository;
    }

    /**
     * Turns a Country instance into a simple array.
     *
     * @param Country $country
     * @return array
     */
    private static function countryToArray(Country $country)
    {
        return [
            'code' => $country->getCountryCode(),
            'name' => $country->getName(),
            'numeric_code' => $country->getNumericCode(),
            'alpha3_code' => $country->getThreeLetterCode(),
        ];
    }

    public static function isAcceptedCountry(string $countryCode, string $countriesList): bool
    {
        $countries = array_filter(
            array_map(
                'trim',
                explode(
                    ',',
                    strtoupper($countriesList)
                )
            )
        );

        if (count($countries) === 0) {
            return true;
        }

        $countryCode = strtoupper($countryCode);
        if (in_array($countryCode, $countries, true)) {
            return true;
        }

        if (in_array('-' . $countryCode, $countries, true)) {
            return false;
        }

        if (static::isInEuropeanUnion($countryCode)) {
            if (in_array('EU', $countries, true)) {
                return true;
            }
            if (in_array('-EU', $countries, true)) {
                return false;
            }
        }

        $positiveMatches = array_filter($countries, function ($c) {
            return strpos($c, '-') === false;
        });
        if (count($positiveMatches) === 0) {
            return true;
        }

        return false;
    }

    public static function isInEuropeanUnion($countryCode): bool
    {
        return in_array(
            strtoupper($countryCode),
            ['BE','BG', 'CZ', 'DK', 'DE', 'EE', 'IE', 'ES', 'FR', 'GR', 'HR', 'IT', 'CY',
            'LV', 'LT', 'LU', 'HU', 'MT', 'NL', 'AT', 'PL', 'PT', 'RO', 'SI', 'SK', 'FI', 'SE'],
            true
        );
    }
}
