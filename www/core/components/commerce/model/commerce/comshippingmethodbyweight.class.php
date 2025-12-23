<?php

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\WeightPriceField;
use modmore\Commerce\Admin\Widgets\Form\WeightUnitField;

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
class comShippingMethodByWeight extends comShippingMethod
{
    public function isAvailableForShipment(comOrderShipment $shipment)
    {
        $isAvailable = parent::isAvailableForShipment($shipment);
        if (!$isAvailable) {
            // Fail early if it's already not available according to the shared logic
            return false;
        }

        $unit = $this->getProperty('weight_unit', 'kg');
        $totalWeight = $shipment->getWeight();
        $totalWeightValue = $totalWeight->toUnit($unit);

        $min = $this->getProperty('min_weight');
        if ($min > $totalWeightValue) {
            return false;
        }

        $max = $this->getProperty('max_weight');
        if ($max > 0 && $totalWeightValue >= $max) {
            return false;
        }

        return true;
    }

    public function getPriceForShipment(comOrderShipment $shipment)
    {
        $unit = $this->getProperty('weight_unit', 'kg');
        $totalWeight = $shipment->getWeight();
        $totalWeightValue = $totalWeight->toUnit($unit);

        /** @var array $definition */
        $definition = $this->getProperty('weights', []);
        if (!is_array($definition)) {
            $definition = json_decode($definition, true);
        }
        if (is_array($definition)) {
            foreach ($definition as $opt) {
                if (
                    $opt['from'] <= $totalWeightValue &&
                    (empty($opt['until']) || $opt['until'] > $totalWeightValue)
                ) {
                    return $opt['price'];
                }
            }
        }
        return parent::getPriceForShipment($shipment);
    }


    public function getModelFields()
    {
        $fields = [];
        $fields[] = new WeightUnitField($this->commerce, [
            'name' => 'properties[weight_unit]',
            'label' => $this->adapter->lexicon('commerce.weight_unit'),
            'value' => $this->getProperty('weight_unit', $this->commerce->getOption('commerce.default_weight_unit')),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'properties[min_weight]',
            'label' => $this->adapter->lexicon('commerce.min_weight'),
            'value' => $this->getProperty('min_weight', 0),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'properties[max_weight]',
            'label' => $this->adapter->lexicon('commerce.max_weight'),
            'value' => $this->getProperty('max_weight', 0),
        ]);


        $fields[] = new WeightPriceField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.weights'),
            'name' => 'properties[weights]',
            'value' => $this->getProperty('weights'),
        ]);

        return $fields;
    }
}
