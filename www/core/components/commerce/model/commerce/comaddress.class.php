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
class comAddress extends comSimpleObject
{
    public function toArray($keyPrefix = '', $rawValues = false, $excludeLazy = false, $includeRelated = false)
    {
        $array = parent::toArray($keyPrefix, $rawValues, $excludeLazy, $includeRelated);

        if (!$excludeLazy) {
            $country = Countries::get($this->get('country'));
            if (is_array($country)) {
                $array[$keyPrefix . 'country_formatted'] = $country['name'];
                $array[$keyPrefix . 'country_short_name'] = $country['name'];
                $array[$keyPrefix . 'country_long_name'] = $country['name'];
                $array[$keyPrefix . 'country_numeric_code'] = $country['numeric_code'];
                $array[$keyPrefix . 'country_alpha2_code'] = $country['code'];
                $array[$keyPrefix . 'country_alpha3_code'] = $country['alpha3_code'];
            }
        }
        return $array;
    }

    /**
     * Returns an array of the address fields only
     *
     * @return array
     */
    public function getAddressFields()
    {
        return $this->get([
            'fullname',
            'firstname',
            'lastname',
            'company',
            'address1',
            'address2',
            'address3',
            'zip',
            'city',
            'state',
            'country',
            'phone',
            'mobile',
            'email',
            'notes',
        ]);
    }
}
