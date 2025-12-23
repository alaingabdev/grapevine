<?php

use modmore\Commerce\Admin\Widgets\Form\CountryField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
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
class comOrderAddress extends comSimpleObject
{
    /** @var comAddress */
    protected $_address;
    /** @var comOrder */
    protected $_order;

    public function getOrder()
    {
        if (!$this->_order) {
            $this->_order = $this->adapter->getObject('comOrder', $this->get('order'));
        }
        return $this->_order;
    }

    public function fromUserAddress(comAddress $address)
    {
        $this->fromArray(
            $address->getAddressFields()
        );
        $this->setProperties($address->getProperties());
        $this->set('user_address', $address->get('id'));
    }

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
     * Define model-specific fields that should be added to the create/edit panels for this object.
     *
     * @return \modmore\Commerce\Admin\Widgets\Form\Field[]
     */
    public function getModelFields()
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'fullname',
            'label' => $this->adapter->lexicon('commerce.address.fullname'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'firstname',
            'label' => $this->adapter->lexicon('commerce.address.firstname'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'lastname',
            'label' => $this->adapter->lexicon('commerce.address.lastname'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'email',
            'label' => $this->adapter->lexicon('commerce.address.email'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'company',
            'label' => $this->adapter->lexicon('commerce.address.company'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'address1',
            'label' => $this->adapter->lexicon('commerce.address.address1'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'address2',
            'label' => $this->adapter->lexicon('commerce.address.address2'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'address3',
            'label' => $this->adapter->lexicon('commerce.address.address3'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'zip',
            'label' => $this->adapter->lexicon('commerce.address.zip'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'city',
            'label' => $this->adapter->lexicon('commerce.address.city'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'state',
            'label' => $this->adapter->lexicon('commerce.address.state'),
        ]);

        $fields[] = new CountryField($this->commerce, [
            'name' => 'country',
            'label' => $this->adapter->lexicon('commerce.address.country'),
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'phone',
            'label' => $this->adapter->lexicon('commerce.address.phone'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'mobile',
            'label' => $this->adapter->lexicon('commerce.address.mobile'),
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'notes',
            'label' => $this->adapter->lexicon('commerce.address.notes'),
        ]);

        return $fields;
    }
}
