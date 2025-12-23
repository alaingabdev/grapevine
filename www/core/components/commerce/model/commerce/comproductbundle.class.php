<?php

use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Admin\Widgets\Form\ImageField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\PricingField;
use modmore\Commerce\Admin\Widgets\Form\ProductQuantityField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\Tab;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\Form\WeightUnitField;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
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
class comProductBundle extends comProduct
{
    /** @var  comProductBundleProduct[] */
    protected $_products = [];

    public function getProducts()
    {
        if (count($this->_products) === 0) {
            $this->_products = [];
            $recursivePrevention = [
                $this->get('id')
            ];

            $c = $this->adapter->newQuery('comProductBundleProduct');
            $c->where([
                'bundle' => $this->get('id')
            ]);

            /** @var comProductBundleProduct $bundleProduct */
            foreach ($this->adapter->getIterator('comProductBundleProduct', $c) as $bundleProduct) {
                if (in_array($bundleProduct->get('product'), $recursivePrevention, true)) {
                    continue;
                }
                $recursivePrevention[] = $bundleProduct->get('product');

                $product = $this->adapter->getObject('comProduct', ['id' => $bundleProduct->get('product')]);
                if ($product instanceof comProduct) {
                    $bundleProduct->setProduct($product);
                }
                $this->_products[$bundleProduct->get('product')] = $bundleProduct;
            }
        }
        return $this->_products;
    }

    /**
     * Returns the current stock level
     *
     * @return int
     */
    public function getStock()
    {
        $stockLevels = [];
        $infinite = true;

        /** @var comProductBundleProduct[] $products */
        $products = $this->getProducts();
        foreach ($products as $bundleProduct) {
            $quantity = $bundleProduct->get('quantity');

            $product = $bundleProduct->getProduct();
            $infinite = $infinite && $product && $product->hasInfiniteStock();
            $productStock = $product ? $product->getStock() : 0;

            $stockLevels[] = floor($productStock / $quantity);
        }

        $stock = count($stockLevels) > 0 ? min($stockLevels) : 0;
        $this->set('stock', $stock);
        $this->set('stock_infinite', $infinite);
        if (count($this->_dirty) > 0) {
            $this->save();
        }

        return $stock;
    }

    /**
     * Returns the current stock level, by combining the weight of all bundle products
     *
     * @return Mass|null
     */
    public function getWeight()
    {
        try {
            $unit = $this->get('weight_unit');
            if (empty($unit)) {
                $unit = $this->adapter->getOption('commerce.default_weight_unit', null, 'kg', true);
            }

            // Make sure the unit is valid and does not trigger an uncaught error later
            try {
                Mass::getUnit($unit);
            } catch (\PhpUnitsOfMeasure\Exception\UnknownUnitOfMeasure $e) {
                $this->adapter->log(1, 'Unit "' . $unit . '" configured on Product Bundle ' . $this->get('id') . ' is not a recognised unit, falling back to "kg"');
                $unit = 'kg';
            }

            $total = new Mass(0, $unit);

            /** @var comProductBundleProduct[] $products */
            $products = $this->getProducts();
            foreach ($products as $bundleProduct) {
                $quantity = $bundleProduct->get('quantity');
                $product = $bundleProduct->getProduct();
                if ($product && $weight = $product->getWeight()) {
                    $i = 0;
                    while ($i < $quantity) {
                        $total = $total->add($weight);
                        $i++;
                    }
                }
            }
            $this->set('weight', $total->toUnit($unit));
            $this->set('weight_unit', $unit);
            if (count($this->_dirty) > 0) {
                $this->save();
            }
            return $total;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Updates the product stock (e.g. when an order was paid or new stock was received).
     *
     * @param int $quantitySold
     * @param int $quantitySupplied
     * @return int
     */
    public function updateStock($quantitySold = 0, $quantitySupplied = 0)
    {
        /** @var comProductBundleProduct[] $products */
        $products = $this->getProducts();
        foreach ($products as $bundleProduct) {
            $quantity = $bundleProduct->get('quantity');
            $product = $bundleProduct->getProduct();
            if ($product) {
                $product->updateStock($quantitySold * $quantity, $quantitySupplied * $quantity);
            }
        }
        return $this->getStock();
    }

    public function synchronise()
    {
        $this->getWeight();
        $this->getStock();
        $this->hasInfiniteStock();
        return $this->save();
    }

    /**
     * {@inheritdoc}
     *
     * For Bundle Products specifically, this also adds the sub product information.
     *
     * @param string $keyPrefix
     * @param bool|false $rawValues
     * @param bool|false $excludeLazy
     * @param bool|false $includeRelated
     * @return array
     */
    public function toArray($keyPrefix = '', $rawValues = false, $excludeLazy = false, $includeRelated = false)
    {
        // First we let comSimpleObject/xPDOObject.toArray do the hard work, parsing through all the values.
        $array = parent::toArray($keyPrefix, $rawValues, $excludeLazy, $includeRelated);
        if (!$rawValues) {
            $productsArray = [];
            $products = $this->getProducts();
            foreach ($products as $bundleProduct) {
                $bparray = $bundleProduct->toArray();
                if ($product = $bundleProduct->getProduct()) {
                    $bparray['product'] = $product->toArray();
                }
                $productsArray[] = $bparray;
            }
            $array[$keyPrefix . 'products'] = $productsArray;
        }

        return $array;
    }


    public function getModelFields()
    {
        $fields[] = new TextField($this->commerce, [
            'name' => 'sku',
            'label' => $this->adapter->lexicon('commerce.sku'),
            'validation' => [
                new Required(),
                new Length(3, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'validation' => [
                new Required(),
                new Length(3, 190),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
        ]);

        $fields[] = new ImageField($this->commerce, [
            'name' => 'image',
            'label' => $this->adapter->lexicon('commerce.image'),
            'description' => $this->adapter->lexicon('commerce.image.description'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'barcode',
            'label' => $this->adapter->lexicon('commerce.barcode'),
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.products'),
        ]);

        $prodQuantValue = [];
        $products = $this->getProducts();
        foreach ($products as $product) {
            $prodQuantValue[] = [
                'product' => $product->get('product'),
                'quantity' => $product->get('quantity'),
            ];
        }
        $fields[] = new ProductQuantityField($this->commerce, [
            'name' => 'products',
            'label' => $this->adapter->lexicon('commerce.products'),
            'value' => $prodQuantValue
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shippingmethods.pricing'),
        ]);

        $enabledCurrencies = $this->commerce->getEnabledCurrencies();
        /** @var ItemPricingInterface $pricing */
        $pricing = [];
        foreach ($enabledCurrencies as $currencyCode => $currency) {
            $pricing[$currencyCode] = $this->getPricing($currency);
        }

        $fields[] = new PricingField($this->commerce, [
            'name' => 'pricing',
            'label' => $this->adapter->lexicon('commerce.price'),
            'pricing' => $pricing,
        ]);

        $groups = [];
        $c = $this->adapter->newQuery('comTaxGroup');
        $c->where(['active' => true]);
        $c->sortby('name', 'ASC');
        foreach ($this->adapter->getIterator('comTaxGroup', $c) as $group) {
            $groups[] = [
                'value' => $group->get('id'),
                'label' => $group->get('name'),
            ];
        }
        $fields[] = new SelectField($this->commerce, [
            'name' => 'tax_group',
            'label' => $this->adapter->lexicon('commerce.tax_group'),
            'options' => $groups,
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.delivery'),
        ]);

        $fields[] = new DeliveryTypeField($this->commerce, [
            'name' => 'delivery_type',
            'label' => $this->adapter->lexicon('commerce.delivery_type')
        ]);

        if ($delType = $this->getDeliveryType()) {
            $shipment = $delType->get('shipment_type');
            if (!empty($shipment) && class_exists($shipment)) {
                $shipmentFields = $shipment::getFieldsForProduct($this->commerce, $this, $delType);
                $fields = array_merge($fields, $shipmentFields);
            }
        }

        $fields[] = new WeightUnitField($this->commerce, [
            'name' => 'weight_unit',
            'label' => $this->adapter->lexicon('commerce.weight_unit'),
            'value' => $this->adapter->getOption('commerce.default_weight_unit')
        ]);

        return $fields;
    }


    public function setFieldValueProducts(array $value)
    {
        // Make sure the product bundle was saved [S19468]
        if ($this->get('id') < 1) {
            $this->save();
        }

        $products = $this->getProducts();
        $productIds = [];
        foreach ($value as $row) {
            $prodId = (int)$row['product'];
            $quantity = (int)$row['quantity'];
            $productIds[] = $prodId;
            if (array_key_exists($prodId, $products)) {
                if ($quantity >= 1) {
                    $products[$prodId]->set('quantity', $quantity);
                    if (count($products[$prodId]->_dirty) > 0) {
                        $products[$prodId]->save();
                    }
                } else {
                    $products[$prodId]->remove();
                }
            } else {
                $product = $this->adapter->newObject('comProductBundleProduct');
                $product->set('bundle', $this->get('id'));
                $product->set('product', $prodId);
                $product->set('quantity', $row['quantity']);
                $product->save();
            }
        }

        foreach ($products as $existingProduct) {
            if (!in_array($existingProduct->get('product'), $productIds, true)) {
                $existingProduct->remove();
            }
        }

        $this->_products = [];
    }

    /**
     * @return string
     */
    public function getTVExtraInformation()
    {
        $phs = [
            'products' => [],
        ];
        $products = $this->getProducts();
        foreach ($products as $productJoin) {
            if ($product = $productJoin->getProduct()) {
                $ta = $product->toArray();
                $ta['quantity'] = $productJoin->get('quantity');
                $phs['products'][] = $ta;
            }
        }

        try {
            return $this->commerce->view()->render('admin/tvs/products/extra_bundle.twig', $phs);
        } catch (\modmore\Commerce\Exceptions\ViewException $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param comOrderItem $item
     * @return string
     */
    public function getOrderDetailRow(comOrderItem $item)
    {
        $bundled = $this->getProducts();
        $bundledProductInformation = [];
        foreach ($bundled as $bundleProduct) {
            if ($actualProduct = $bundleProduct->getProduct()) {
                $bundledProductInformation[] = array_merge(
                    [
                        'quantity' => $bundleProduct->get('quantity'),
                    ],
                    $actualProduct->toArray()
                );
            }
        }
        try {
            return $this->commerce->view()->render('admin/orders/items_bundle_products.twig', [
                'products' => $bundledProductInformation,
                'bundle_quantity' => $item->get('quantity')
            ]);
        } catch (\modmore\Commerce\Exceptions\ViewException $e) {
            return $e->getMessage();
        }
    }

    /**
     * Duplicates the bundle product, and the associated product records as well.
     *
     * @param array $options
     * @return bool|comSimpleObject
     */
    public function duplicate(array $options = [])
    {
        if ($new = parent::duplicate($options)) {
            $c = $this->adapter->newQuery('comProductBundleProduct');
            $c->where([
                'bundle' => $this->get('id')
            ]);

            /** @var comProductBundleProduct $bundleProduct */
            foreach ($this->adapter->getIterator('comProductBundleProduct', $c) as $bundleProduct) {
                $newBundle = $this->adapter->newObject('comProductBundleProduct');
                $newBundle->fromArray($bundleProduct->toArray());
                $newBundle->set('bundle', $new->get('id'));
                $newBundle->save();
            }

            return $new;
        }
        return false;
    }
}
