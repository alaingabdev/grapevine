<?php

namespace modmore\Commerce\Taxes;

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\TextField;

class Manual extends RateProvider
{
    public function getModelFields(\comTaxRule $rule)
    {
        $fields = [];

        $options = $rule->get('rate_provider_options');
        if (!is_array($options)) {
            $options = [];
        }

        $fields[] = new NumberField($this->commerce, [
            'name' => 'rate_provider_options[rate]',
            'label' => $this->adapter->lexicon('commerce.manualtax.rate'),
            'description' => $this->adapter->lexicon('commerce.manualtax.rate.description'),
            'default' => 'standard',
            'value' => array_key_exists('rate', $options) ? $options['rate'] : null,
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'rate_provider_options[key]',
            'label' => $this->adapter->lexicon('commerce.manualtax.key'),
            'description' => $this->adapter->lexicon('commerce.manualtax.key.description'),
            'value' => array_key_exists('key', $options) ? $options['key'] : null,
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'rate_provider_options[name]',
            'label' => $this->adapter->lexicon('commerce.name'),
            'description' => $this->adapter->lexicon('commerce.manualtax.name.description'),
            'value' => array_key_exists('name', $options) ? $options['name'] : null,
            'translations' => $rule->getTranslations('rate_provider_options.name')
        ]);

        return $fields;
    }

    /**
     * @return \comTaxRate[]
     */
    public function determine()
    {
        $percentage = (float)$this->getOption('rate', 0.00);
        $key = $this->getOption('key', 'TAX-' . $percentage);
        $name = $this->getOption('name', $percentage . '% VAT');
        $taxRate = $this->getTaxRateObject($key, $name, $percentage);
        return [$taxRate];
    }

    public function getTaxRateObject($key, $name, $percentage)
    {
        /** @var \comTaxRate $taxRate */
        $taxRate = $this->adapter->getObject('comTaxRate', array(
            'key' => $key,
            'rate_provider' => __CLASS__,
            'percentage' => number_format($percentage, 4, '.', ''),
        ));

        if (!$taxRate) {
            $taxRate = $this->adapter->newObject('comTaxRate', array(
                'key' => $key,
                'rate_provider' => __CLASS__,
                'percentage' => number_format($percentage, 4, '.', ''),
            ));
        }
        $taxRate->set('name', $name);
        $taxRate->save();

        // Copy the current translations from the tax rule name to the instanced tax rate
        if ($this->rule instanceof \comTaxRule) {
            foreach ($this->rule->getTranslations('rate_provider_options.name') as $lang => $data) {
                if (!empty($data['value'])) {
                    $taxRate->setTranslation('name', $lang, $data['value']);
                }
            }
        }

        return $taxRate;
    }
}
