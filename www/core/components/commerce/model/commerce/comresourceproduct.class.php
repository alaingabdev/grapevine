<?php

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use PhpUnitsOfMeasure\PhysicalQuantity\Mass;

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
class comResourceProduct extends comProduct
{
    protected $_target = false;
    protected $_deferSave = false;

    /**
     * Grabs the SKU for the product.
     *
     * @return mixed|string
     */
    public function getSku()
    {
        $sku = $this->get('sku');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.sku_field', null, 'alias');
            $sku = (string)$this->getTargetField($target, $field);
            $this->set('sku', $sku);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $sku;
    }

    /**
     * Grabs the name (for in the cart/order) for the product.
     *
     * @return mixed|string
     */
    public function getName()
    {
        $name = $this->get('name');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.name_field', null, 'pagetitle');
            $name = (string)$this->getTargetField($target, $field);
            $this->set('name', $name);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $name;
    }

    /**
     * Grabs the description for the product.
     *
     * @return mixed|string
     */
    public function getDescription()
    {
        $description = $this->get('description');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.description_field', null, 'description');
            $description = (string)$this->getTargetField($target, $field);
            $this->set('description', $description);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $description;
    }

    /**
     * Grabs the price for the product.
     *
     * @return mixed|string
     */
    public function getPrice()
    {
        $value = $this->get('price');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.price_field', null, 'tv.price');
            $value = $this->getTargetField($target, $field);

            if ($this->adapter->getOption('commerce.resourceproduct.price_field_decimals', null, true)) {
                $units = $this->commerce->currency->get('subunits');
                $value = (float)str_replace(',', '.', $value);
                $value = (int)round($value * pow(10, $units));
            }

            $this->set('price', $value);
            if (!$this->_deferSave) {
                $this->save();
            }
        }

        $price = new \modmore\Commerce\Products\Price($this->commerce);
        $price->set($value, $this->commerce->currency);
        return $price;
    }

    protected function getRawPricing()
    {
        $value = parent::getRawPricing();
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.pricing_field', null, 'tv.pricing');
            $value = $this->getTargetField($target, $field);
            $this->set('pricing', $value);
            $value = json_decode($value, true);
            if (!is_array($value)) {
                $value = [];
            }
        }
        return $value;
    }

    protected function setRawPricing(array $pricing)
    {
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.pricing_field', null, 'tv.pricing');
            $this->setTargetField($target, $field, json_encode($pricing));
        }
    }

    /**
     * Grabs the product image.
     *
     * @return mixed|string
     */
    public function getImage()
    {
        $image = $this->get('image');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.image_field', null, 'tv.image');
            if (substr($field, 0, 3) === 'tv.') {
                // Contrary to the other fields that fetch the raw TV value, for the image we do use the getTVValue method.
                // This way its URL will be properly processed with the assigned media source.
                $tvName = substr($field, 3);
                $image = (string)$target->getTVValue($tvName);
            } else {
                $image = (string)$this->getTargetField($target, $field);
            }
            $this->set('image', $image);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $image;
    }

    /**
     * Grabs the description for the product.
     *
     * @return mixed|string
     */
    public function getStock()
    {
        $stock = $this->get('stock');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.stock_field', null, 'tv.stock');
            $stock = (int)$this->getTargetField($target, $field);
            $this->set('stock', $stock);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $stock;
    }

    public function hasInfiniteStock(): bool
    {
        $infiniteStock = false;
        $field = $this->adapter->getOption('commerce.resourceproduct.stock_infinite_field');
        if ($target = $this->getTarget()) {
            $infiniteStock = (bool)$this->getTargetField($target, $field);
            $this->set('stock_infinite', $infiniteStock);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $infiniteStock;
    }

    /**
     * Returns the current stock level
     *
     * @return Mass|null
     */
    public function getWeight()
    {
        if ($target = $this->getTarget()) {
            // Get the weight
            $valueField = $this->adapter->getOption('commerce.resourceproduct.weight_field', null, 'tv.weight');
            $value = (float)$this->getTargetField($target, $valueField);
            $this->set('weight', $value);

            // Get the unit
            $unitField = $this->adapter->getOption('commerce.resourceproduct.weight_unit_field', null, 'tv.weight_unit');
            $unit = $this->getTargetField($target, $unitField);
            if (empty($unit)) {
                $unit = $this->adapter->getOption('commerce.default_weight_unit', null, 'kg', true);
            }

            // Make sure the unit is valid and does not trigger an uncaught error later
            try {
                Mass::getUnit($unit);
            } catch (\PhpUnitsOfMeasure\Exception\UnknownUnitOfMeasure $e) {
                $this->adapter->log(1, 'Unit "' . $unit . '" configured on Resource ' . $this->get('target') . ' is not a recognised unit, falling back to "kg"');
                $unit = 'kg';
            }

            $this->set('weight_unit', $unit);
            if (!$this->_deferSave) {
                $this->save();
            }
        }

        $value = $this->get('weight');
        $unit = $this->get('weight_unit');
        if (!empty($unit)) {
            try {
                return new Mass($value, $unit);
            } catch (Exception $e) {
            }
        }
        return null;
    }

    /**
     * Grabs the description for the product.
     *
     * @return mixed|string
     */
    public function getTaxGroup()
    {
        if ($this->taxGroup) {
            return $this->taxGroup;
        }
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.tax_group_field', null, 'tv.tax_group');
            $id = (int)$this->getTargetField($target, $field);

            if ($id < 1) {
                $id = (int)$this->adapter->getOption('commerce.default_tax_group');
            }
            $this->set('tax_group', $id);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return parent::getTaxGroup();
    }

    /**
     * Returns the delivery type for the product, or false if there are none.
     *
     * @return comDeliveryType|false
     */
    public function getDeliveryType()
    {
        if ($this->deliveryType) {
            return $this->deliveryType;
        }

        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.delivery_type_field', null, 'tv.delivery_type');
            $id = (int)$this->getTargetField($target, $field);
            $this->set('delivery_type', $id);
            if (!$this->_deferSave) {
                $this->save();
            }
        }

        return parent::getDeliveryType();
    }

    /**
     * Grabs the barcode for the product
     *
     * @return mixed|string
     */
    public function getBarcode()
    {
        $barcode = $this->get('barcode');
        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.barcode_field', null, 'tv.barcode');
            $barcode = (int)$this->getTargetField($target, $field);
            $this->set('barcode', $barcode);
            if (!$this->_deferSave) {
                $this->save();
            }
        }
        return $barcode;
    }

    public function updateStock($quantitySold = 0, $quantitySupplied = 0)
    {
        $stock = parent::updateStock($quantitySold, $quantitySupplied);

        if ($target = $this->getTarget()) {
            $field = $this->adapter->getOption('commerce.resourceproduct.stock_field', null, 'tv.stock');
            $this->setTargetField($target, $field, $stock);
            $this->save();
        }

        return $stock;
    }

    /**
     * Grabs the related Resource target
     *
     * @return modResource|false|null
     */
    public function getTarget()
    {
        if (!$this->_target) {
            $this->_target = $this->adapter->getObject('modResource', $this->get('target'));
        }
        return $this->_target;
    }

    /**
     * @param modResource $target
     * @param string $field
     * @return mixed
     */
    public function getTargetField($target, $field)
    {
        if (substr($field, 0, 3) === 'tv.') {
            $tvName = substr($field, 3);
            $tv = $this->adapter->getObject('modTemplateVar', ['name' => $tvName]);
            if (!$tv) {
                return null;
            }
            $tvr = $this->adapter->getObject('modTemplateVarResource', [
                'tmplvarid' => $tv->get('id'),
                'contentid' => $target->get('id'),
            ]);
            return $tvr ? $tvr->get('value') : $target->getTVValue($tvName);
        }

        return $target->get($field);
    }

    /**
     * @param modResource $target
     * @param string $field
     * @param mixed $value
     * @return mixed
     */
    public function setTargetField($target, $field, $value)
    {
        if (substr($field, 0, 3) === 'tv.') {
            return $target->setTVValue(substr($field, 3), $value);
        } else {
            return $target->set($field, $value);
        }
    }

    public function getLink()
    {
        if ($target = $this->getTarget()) {
            return $this->adapter->makeResourceUrl($target->get('id'), '', [], 'full');
        }
        return false;
    }

    public function getEditCatalogLink()
    {
        if ($target = $this->getTarget()) {
            $url = $this->adapter->getOption('manager_url');
            $url .= '?a=resource/update';
            $url .= '&id=' . $this->getTargetField($target, 'id');
            return $url;
        }
        return false;
    }

    public function getModelFields()
    {
        $fields = [];

        $fields[] = new NumberField($this->commerce, [
            'name' => 'target',
            'label' => $this->adapter->lexicon('commerce.resourceproduct.target'),
            'description' => $this->adapter->lexicon('commerce.resourceproduct.target_desc'),
        ]);

        return $fields;
    }

    public function synchronise()
    {
        $this->_deferSave = true;
        $this->getSku();
        $this->getPrice();
        $this->getRawPricing();
        $this->getName();
        $this->getDescription();
        $this->getWeight();
        $this->getStock();
        $this->hasInfiniteStock();
        $this->getImage();
        $this->getTaxGroup();
        $this->getDeliveryType();
        $this->getBarcode();
        $this->_deferSave = false;
        return $this->save();
    }

    public function save($cacheFlag = null)
    {
        $this->_deferSave = true;
        $return = parent::save($cacheFlag);
        $this->_deferSave = false;
        return $return;
    }
}
