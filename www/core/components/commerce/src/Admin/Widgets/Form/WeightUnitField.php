<?php

namespace modmore\Commerce\Admin\Widgets\Form;

use PhpUnitsOfMeasure\Exception\UnknownUnitOfMeasure;
use PhpUnitsOfMeasure\PhysicalQuantity\Mass;

class WeightUnitField extends SelectField
{
    public function getOptions()
    {
        if (count($this->options) > 0) {
            return $this->options;
        }
        $options = [];
        /** @var \PhpUnitsOfMeasure\UnitOfMeasure[] $massUnits */
        $massUnits = Mass::getUnitDefinitions();
        $allowedUnits = $this->commerce->getOption('commerce.allowed_weight_units', null, 'g,kg,lb,oz,st');
        $allowedUnits = explode(',', strtolower($allowedUnits));
        $allowedUnits = array_map('trim', $allowedUnits);

        foreach ($allowedUnits as $requestedUnit) {
            try {
                $definition = Mass::getUnit($requestedUnit);
                $unitName = $definition->getName();
                $aliases = $definition->getAliases();
                $fullUnitName = end($aliases);
                $options[] = [
                    'label' => !empty($fullUnitName) ? $unitName . ' (' . $fullUnitName . ')' : $unitName,
                    'value' => $unitName
                ];
            } catch (UnknownUnitOfMeasure $e) {
                $this->adapter->log(1, 'Unit ' . $requestedUnit . ' is not a valid weight unit, please correct your commerce.allowed_weight_unit system setting.');
            }
        }

//        foreach ($massUnits as $definition) {
//            $unitName = $definition->getName();
//            if (count($allowedUnits) > 0 && in_array($unitName, $allowedUnits, true)) {
//                $aliases = $definition->getAliases();
//                $last = end($aliases);
//                $options[] = [
//                    'label' => !empty($last) ? $unitName . ' (' . $last . ')' : $unitName,
//                    'value' => $unitName
//                ];
//            }
//        }
        $this->options = $options;
        return $options;
    }
}
