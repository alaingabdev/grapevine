<?php

namespace modmore\Commerce\Taxes;

use modmore\Commerce\Admin\Widgets\Form\SelectField;

class TaxJar extends RateProvider
{
    public function getModelFields(\comTaxRule $rule)
    {
        $fields = [];

        $values = $rule->get('rate_provider_options');
        if (!is_array($values)) {
            $values = [];
        }

        $options = [];
        $options[] = [
            'value' => '',
            'label' => $this->adapter->lexicon('commerce.taxjar.product_category.non_exempt')
        ];


        $cachePool = $this->adapter->getCacheService('commerce_taxjar');
        $cacheItem = $cachePool->getItem('product_tax_codes');
        if ($cacheItem->isHit()) {
            $categories = $cacheItem->get();
        } else {
            try {
                $client = \TaxJar\Client::withApiKey($this->adapter->getOption('commerce.taxjar.api_key'));
                /** @var \stdClass[] $categories */
                $categories = $client->categories();
                usort($categories, function ($a, $b) {
                    return $a->product_tax_code > $b->product_tax_code;
                });
                $cacheItem->set($categories);
                $cachePool->save($cacheItem);
            } catch (\TaxJar\Exception $e) {
                $this->adapter->log(1, '[Commerce/TaxJar] Unable to list exempted product categories: ' . $e->getMessage());
                $categories = [];
            }
        }

        foreach ($categories as $category) {
            $options[] = [
                'value' => $category->product_tax_code,
                'label' => '[' . $category->product_tax_code . '] ' . $category->name . ': ' . $category->description,
            ];
        }

        $fields[] = new SelectField($this->commerce, [
            'name' => 'rate_provider_options[product_category]',
            'label' => $this->adapter->lexicon('commerce.taxjar.product_category'),
            'description' => $this->adapter->lexicon('commerce.taxjar.product_category.description'),
            'value' => array_key_exists('product_category', $values) ? $values['product_category'] : null,
            'options' => $options,
        ]);

        return $fields;
    }

    /**
     * @return \comTaxRate[]
     */
    public function determine()
    {
        $address = $this->order->getShippingAddress();
        if (!$address) {
            $address = $this->order->getExpectedAddress();
        }
        $this->address = $address;

        $country = $address->get('country');
        if (empty($country)) {
            return [];
        }

        $state = $address->get('state');
        $zip = $address->get('zip');
        $city = $address->get('city');
        $street = $address->get('address1');

        // Make sure to check conditionally required fields are provided to avoid errors
        if ($country === 'US' && (empty($zip) || empty($state))) {
            return [];
        }
        if ($country === 'CA' && empty($state)) {
            return [];
        }

        // generate a short hash for city + street
        $hash = base_convert(sprintf('%u', crc32($city . $street)), 10, 36);
        $cacheKey = 'rates-' . $address->get('country') . '-' . $state . '-' . $zip . '-' . $hash;
        $productCategory = $this->getOption('product_category', null);
        if (!empty($productCategory)) {
            $cacheKey .= '-' . $productCategory;
        }

        // Prevent a cache file from being used for both items and shipments by giving them unique cacheKeys
        if ($this->item instanceof \comOrderItem) {
            $cacheKey .= '-item';
        }
        if ($this->shipment instanceof \comOrderShipment) {
            $cacheKey .= '-shipment';
        }

        $cachePool = $this->adapter->getCacheService('commerce_taxjar');
        $cacheItem = $cachePool->getItem($cacheKey);
        if ($cacheItem->isHit()) {
            return $this->applyRates($cacheItem->get());
        }

        if ($rates = $this->getRatesFor($country, $state, $zip, $city, $street)) {
            $cacheItem->set($rates);
            $cacheItem->expiresAfter(3 * 24 * 3600);
            $cachePool->save($cacheItem);
            return $this->applyRates($rates);
        }
        return [];
    }

    public function getRatesFor($country, $state, $zip, $city = null, $street = null)
    {
        try {
            $client = \TaxJar\Client::withApiKey($this->adapter->getOption('commerce.taxjar.api_key'));
            $data = [
                'from_country' => $this->adapter->getOption('commerce.taxjar.nexus_country', null, 'US'),
                'from_zip' => $this->adapter->getOption('commerce.taxjar.nexus_zip', null, null),
                'from_state' => $this->adapter->getOption('commerce.taxjar.nexus_state', null, null),
                'from_city' => $this->adapter->getOption('commerce.taxjar.nexus_city', null, null),
                'from_street' => $this->adapter->getOption('commerce.taxjar.nexus_street', null, null),
                'to_country' => $country,
                'to_state' => $state,
                'to_zip' => $zip,
                'to_city' => $city,
                'to_street' => $street,
                'amount' => 0,
                'shipping' => 0,
                'line_items' => []
            ];

            $data['customer_id'] = $this->address->get('email');

            if ($this->item instanceof \comOrderItem) {
                $data['amount'] = $this->item->get('total_before_tax') / 100;
                $data['line_items'][] = [
                    'quantity' => $this->item->get('quantity'),
                    'unit_price' => $this->item->get('price') / 100,
                    'product_tax_code' => $this->getOption('product_category', null)
                ];
            }
            if ($this->shipment instanceof \comOrderShipment) {
                $data['shipping'] = $this->shipment->get('fee') / 100;
            }

            return $client->taxForOrder($data);
        } catch (\TaxJar\Exception $e) {
            $this->adapter->log(1, '[Commerce/TaxJar] Checking sales tax with TaxJar resulted in exception ' . $e->getMessage());
            $this->order->log('TaxJar exception while attempting to calculate sales tax: ' . $e->getMessage());
            return false;
        }
    }

    public function applyRates($taxes)
    {
        $apply = [];

        $rates = [
            'state_tax_rate' => 'state',
            'county_tax_rate' => 'county',
            'city_tax_rate' => 'city',
            'special_tax_rate' => 'special',
        ];

        foreach ($rates as $tjRate => $rate) {
            if (isset($taxes->breakdown->{$tjRate}) && $taxes->breakdown->{$tjRate} !== 0.00) {
                $apply[] = $this->getTaxRateObject($rate, $taxes->breakdown->{$tjRate});
            }
        }

        return $apply;
    }

    public function getTaxRateObject($rateType, $percentage)
    {
        $key = [];
        $key[] = 'SALESTAX';
        $key[] = $this->address->get('country');
        if (in_array($rateType, ['state', 'county', 'city', 'special'], true)) {
            $key[] = $this->address->get('state');
        }
        if (in_array($rateType, ['county', 'city', 'special'], true)) {
            $key[] = $this->address->get('zip');
            $key[] = $rateType;
        }
        $key = implode('-', $key);
        $key = strtoupper($key);

        $percentage = round($percentage * 100, 4);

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
        $taxRate->set('name', $this->adapter->lexicon('commerce.taxjar.' . $rateType . '_sales_tax', $this->address->toArray()));
        $taxRate->save();

        return $taxRate;
    }
}
