<?php

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\ImageField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\PricingField;
use modmore\Commerce\Admin\Widgets\Form\Tab;
use modmore\Commerce\Admin\Widgets\Form\TaxGroupField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\Form\WeightUnitField;
use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\Pricing\ProductPricing;
use modmore\Commerce\Pricing\Renderer\TwigRenderer;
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
class comProduct extends comSimpleObject
{
    use \modmore\Commerce\Traits\SoftDelete;

    /** @var comTaxGroup */
    protected $taxGroup;
    /** @var comDeliveryType */
    protected $deliveryType;
    /** @var array */
    public static $translatableFields = ['name', 'description'];
    /** @var array Default allowed fields for JSON output */
    public static array $jsonFields = [
        'name',
        'description',
        'sku',
        'barcode',
        'image'
    ];

    /**
     * Grabs the SKU for the product.
     *
     * @return mixed|string
     */
    public function getSku()
    {
        return $this->get('sku');
    }

    /**
     * Grabs the name (for in the cart/order) for the product.
     *
     * @return mixed|string
     */
    public function getName()
    {
        return $this->getTranslation('name');
    }

    /**
     * Similar to getName(), but will always return the primary value on comProduct which is not a translation.
     *
     * @return string
     */
    public function getPrimaryName(): string
    {
        return $this->get('name');
    }

    /**
     * Grabs the description for the product.
     *
     * @return mixed|string
     */
    public function getDescription()
    {
        return $this->getTranslation('description');
    }

    /**
     * Returns the primary product description.
     *
     * @return string
     */
    public function getPrimaryDescription(): string
    {
        return $this->get('description');
    }

    /**
     * Grabs the price for the product.
     *
     * @return modmore\Commerce\Products\Price
     * @deprecated This methods pre-dates currency-based Pricing support. To override pricing logic in custom product types, define a getRawPricing method.
     * @see comProduct::getPricing()
     * @see comProduct::getRawPricing()
     */
    public function getPrice()
    {
        $price = new modmore\Commerce\Products\Price($this->commerce);
        $price->set($this->get('price'), $this->commerce->currency);
        return $price;
    }

    /**
     * Return the raw per-currency pricing information.
     *
     * @return array
     */
    protected function getRawPricing()
    {
        $raw = $this->get('pricing');
        $raw = json_decode($raw, true) ?: [];

        return $raw;
    }

    /**
     * Stores the raw per-currency pricing information.
     *
     * @param array $pricing
     */
    protected function setRawPricing(array $pricing)
    {
        $this->set('pricing', json_encode($pricing));
    }

    /**
     * Creates an instance of a ProductPricing class for the provided currency. Called by getPricing.
     *
     * May return null if the pricing is not valid; getPricing creates an empty instance in that case.
     *
     * @param comCurrency $currency
     * @return ProductPricing|null
     */
    protected function getPricingInstance(comCurrency $currency)
    {
        $instance = null;
        $raw = $this->getRawPricing();
        $currencyCode = $currency->get('alpha_code');
        if (array_key_exists($currencyCode, $raw)) {
            try {
                $instance = ProductPricing::unserialize(
                    $currency,
                    is_array($raw[$currencyCode]) ? $raw[$currencyCode] : (array)json_decode($raw[$currencyCode], true)
                );
            } catch (InvalidPriceTypeException $e) {
                $this->adapter->log(
                    1,
                    'Could not create Pricing instance for product ' . $this->get('id') . ' with currency ' . $currencyCode . ', received ' . get_class($e) . ' with message: ' . $e->getMessage() . ' // ' . $e->getTraceAsString()
                );
            }
        }

        return $instance;
    }

    /**
     * @param comCurrency $currency
     * @return ItemPricingInterface
     * @final To provide custom pricing information from a custom product type, override getRawPricing instead.
     */
    final public function getPricing(comCurrency $currency)
    {
        $instance = $this->getPricingInstance($currency);

        /**
         * When we could not create a pricing instance, that means one of two things:
         *
         * - The pricing data is not valid. Details will be logged, but we can't easily recover automatically.
         * - There is no Pricing data for this currency yet. In that case, we should create it. Because pricing
         *   per currency was only introduced in 1.0, it's possible a legacy product price is available
         *   through the getPrice method. That's also relevant for custom product types and the resource product
         *   which manage product pricing separately. Ideally such integrations migrate to defining getPricing
         *   instead.
         */
        if (!($instance instanceof ItemPricingInterface)) {
            $legacyPrice = $this->getPrice();
            $newPrice = new \modmore\Commerce\Pricing\Price($currency, $legacyPrice->getPriceForCurrency($currency));
            $instance = new ProductPricing($currency, $newPrice);
        }

        return $instance;
    }

    /**
     * Serializes the provided ItemPricingInterface and stores it with the product. The pricing is stored
     * for each currency, so make sure the currency on the Pricing is set properly.
     *
     * If pricing information for the product already exists for the currency, it is overwritten.
     *
     * This saves the product record.
     *
     * @param ItemPricingInterface $pricing
     * @return bool
     */
    public function savePricing(ItemPricingInterface $pricing)
    {
        $data = $pricing->serialize();
        $currency = $pricing->getCurrency();
        $currencyCode = $currency->get('alpha_code');

        $rawPricing = $this->getRawPricing();
        $rawPricing[$currencyCode] = $data;
        $this->setRawPricing($rawPricing);
        return $this->save();
    }

    /**
     * Returns the current stock level
     *
     * @return int
     */
    public function getStock()
    {
        return $this->get('stock');
    }

    /**
     * Indicates if the stock on this product is infinite (i.e. digital product) or not.
     *
     * @return bool
     */
    public function hasInfiniteStock()
    {
        return (bool)$this->get('stock_infinite');
    }

    /**
     * Returns an image URL.
     *
     * @return string
     */
    public function getImage()
    {
        return $this->get('image');
    }

    /**
     * Returns the current stock level
     *
     * @return Mass|null
     */
    public function getWeight()
    {
        $value = $this->get('weight');
        $unit = $this->get('weight_unit');
        if (empty($unit)) {
            $unit = $this->adapter->getOption('commerce.default_weight_unit', null, 'kg', true);
            $this->set('weight_unit', $unit);
        }

        // Make sure the unit is valid and does not trigger an uncaught error later
        try {
            Mass::getUnit($unit);
        } catch (\PhpUnitsOfMeasure\Exception\UnknownUnitOfMeasure $e) {
            $this->adapter->log(1, 'Unit "' . $unit . '" configured on Product ' . $this->get('id') . ' is not a recognised unit, falling back to "kg"');
            $unit = 'kg';
            $this->set('weight_unit', $unit);
        }

        try {
            return new Mass($value, $unit);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Returns the tax group assigned to the product. This will fall back to the default_tax_group if available.
     *
     * @return comTaxGroup|false
     */
    public function getTaxGroup()
    {
        if ($this->taxGroup) {
            return $this->taxGroup;
        }
        $id = $this->get('tax_group');
        $group = $this->adapter->getObject('comTaxGroup', ['id' => $id]);
        if (!$group) {
            $default = (int)$this->adapter->getOption('commerce.default_tax_group');
            $group = $this->adapter->getObject('comTaxGroup', ['id' => $default]);
        }

        if ($group instanceof comTaxGroup) {
            $this->taxGroup = $group;
            return $group;
        }
        return false;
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
        $id = $this->get('delivery_type');
        $deliveryType = $this->adapter->getObject('comDeliveryType', [
            'id' => $id,
            'removed' => false,
        ]);
        if (!$deliveryType) {
            $default = (int)$this->adapter->getOption('commerce.default_delivery_type');
            $deliveryType = $this->adapter->getObject('comDeliveryType', [
                'id' => $default,
                'removed' => false,
            ]);
        }

        if ($deliveryType instanceof comDeliveryType) {
            $this->deliveryType = $deliveryType;
            return $deliveryType;
        }
        return false;
    }

    public function getBarcode()
    {
        return $this->get('barcode');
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
        $stock = $this->getStock();
        if ($quantitySold > 0) {
            $stock -= $quantitySold;
        }
        if ($quantitySupplied > 0) {
            $stock += $quantitySupplied;
        }
        $this->set('stock', $stock);
        $this->save();
        return $stock;
    }

    /**
     * For extended Product classes, getTarget would load the related target object.
     *
     * @return mixed
     */
    public function getTarget()
    {
        return false;
    }

    /**
     * Returns the link for viewing the product in the frontend. As a standard
     * comProduct instance doesn't automatically have a frontend display, we return
     * false here.
     *
     * Derivatives can implement their own logic here to grab the right url.
     *
     * @return bool|string
     */
    public function getLink()
    {
        return false;
    }

    /**
     * Returns the link for _editing_ the product in the manager. Can return false
     * if there is no way to edit the product in the manager.
     *
     * @return bool|string
     */
    public function getEditLink()
    {
        return $this->adapter->makeAdminUrl('product/update', ['id' => $this->get('id')]);
    }

    /**
     * Returns the link for editing the product information in the catalog, wherever that may be.
     *
     * @return bool|string
     */
    public function getEditCatalogLink()
    {
        return false;
    }

    /**
     * {@inheritdoc}
     *
     * For Products specifically, this also adds the link and edit_link options to the returned array.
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
            $array[$keyPrefix . 'link'] = $this->getLink();
            $array[$keyPrefix . 'edit_link'] = $this->getEditLink();
            $array[$keyPrefix . 'weight_formatted'] = (string)$this->getWeight();

            // Copy the legacy (pre-1.0) comProduct.price to a price_legacy placeholder; just in case there's a reason to use it separately.
            // @deprecated Remove in 2.0
            $array[$keyPrefix . 'price_legacy'] = $array[$keyPrefix . 'price'] ?? 0;
            $array[$keyPrefix . 'price_legacy_formatted'] = $array[$keyPrefix . 'price_formatted'] ?? '';

            // Get the 1.0+ Pricing instance in the current currency
            $pricing = $this->getPricing($this->commerce->currency);

            // Make the regular price in the currency available as comProduct.price
            $regularPrice = $pricing->getRegularPrice();
            $array[$keyPrefix . 'regular_price'] = $regularPrice->getInteger();
            $array[$keyPrefix . 'regular_price_formatted'] = $regularPrice->format();

            /** @var comSessionCartOrderItem $item */
            $item = $this->adapter->newObject('comSessionCartOrderItem');
            $item->set('product', $this->get('id'));

            $realPrice = $pricing->getPriceForItem($item);
            $array[$keyPrefix . 'price'] = $realPrice->getInteger();
            $array[$keyPrefix . 'price_formatted'] = $realPrice->format();
            if ($until = $realPrice->getValidUntil()) {
                $array[$keyPrefix . 'price_valid_until'] = $until->getTimestamp();
            }

            $renderer = new TwigRenderer($this->commerce->view());
            $array[$keyPrefix . 'price_rendered'] = $renderer->format($realPrice);
        }
        return $array;
    }

    public function getTotalSaleQuantity()
    {
        $c = $this->adapter->newQuery('comOrderItem');
        $c->innerJoin('comOrder', 'Order');
        $c->where([
            'comOrderItem.product' => $this->get('id'),
            'Order.class_key:NOT IN' => ['comCartOrder', 'comCancelledOrder'],
            'AND:Order.test:=' => $this->commerce->isTestMode(),
        ]);
        $c->select('SUM(comOrderItem.quantity) as total_quantity');
        $c->groupby('comOrderItem.product');
        $c->prepare();
        if (($stmt = $this->adapter->query($c->toSQL())) && $stmt->execute()) {
            return (int)$stmt->fetchColumn();
        }
        return 0;
    }

    public function getModelFields()
    {
        $fields = [];
        $fields[] = new TextField($this->commerce, [
            'name' => 'sku',
            'label' => $this->adapter->lexicon('commerce.sku'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'translations' => $this->getTranslations('name'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'input_class' => 'product-description',
            'translations' => $this->getTranslations('description'),
            'validation' => [
                new Length(0, 1024),
            ]
        ]);
        $fields[] = new ImageField($this->commerce, [
            'name' => 'image',
            'label' => $this->adapter->lexicon('commerce.image'),
            'description' => $this->adapter->lexicon('commerce.image.description'),
        ]);
        $fields[] = new NumberField($this->commerce, [
            'name' => 'stock',
            'label' => $this->adapter->lexicon('commerce.stock'),
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'stock_infinite',
            'label' => $this->adapter->lexicon('commerce.stock_infinite'),
            'description' => $this->adapter->lexicon('commerce.stock_infinite.desc'),
        ]);
        $fields[] = new NumberField($this->commerce, [
            'name' => 'barcode',
            'label' => $this->adapter->lexicon('commerce.barcode'),
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.shippingmethods.pricing'),
        ]);

        /**
         * The Price field is deprecated as of 1.0, having been replaced with the Pricing field.
         *
         * It's kept around as a hidden field for now, because custom products have been seen to determine
         * the positioning for custom fields relative to the price field, so this should preserve that
         * behaviour temporarily (until 1.3).
         * @deprecated
         */
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'price',
            'label' => $this->adapter->lexicon('commerce.price'),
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

        $fields[] = new TaxGroupField($this->commerce, [
            'name' => 'tax_group',
            'label' => $this->adapter->lexicon('commerce.tax_group'),
            'default' => $this->adapter->getOption('commerce.default_tax_group'),
        ]);

        $fields[] = new Tab($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.delivery'),
        ]);

        $fields[] = new DeliveryTypeField($this->commerce, [
            'name' => 'delivery_type',
            'label' => $this->adapter->lexicon('commerce.delivery_type'),
            'default' => $this->adapter->getOption('commerce.default_delivery_type'),
        ]);

        if ($delType = $this->getDeliveryType()) {
            $shipment = $delType->get('shipment_type');
            if (!empty($shipment) && class_exists($shipment)) {
                $shipmentFields = $shipment::getFieldsForProduct($this->commerce, $this, $delType);
                $fields = array_merge($fields, $shipmentFields);
            }
        }

        $fields[] = new NumberField($this->commerce, [
            'name' => 'weight',
            'label' => $this->adapter->lexicon('commerce.weight'),
        ]);
        $fields[] = new WeightUnitField($this->commerce, [
            'name' => 'weight_unit',
            'label' => $this->adapter->lexicon('commerce.weight_unit'),
            'default' => $this->adapter->getOption('commerce.default_weight_unit')
        ]);

        return $fields;
    }

    /**
     * Called by the FormWidget when saving a field named "pricing", this takes care of accepting the raw JSON
     * from products edited in the component.
     *
     * @param $value
     */
    public function setFieldValuePricing($value)
    {
        $value = is_array($value) ? $value : (array)json_decode($value, true);
        $this->setRawPricing($value);
    }

    public function synchronise()
    {
        return true;
    }

    public function getTVExtraInformation()
    {
        return '';
    }

    public function getOrderDetailRow(comOrderItem $item)
    {
        return '';
    }

    public function save($cacheFlag = null)
    {
        $saved = parent::save($cacheFlag);
        $this->updatePriceIndex();
        return $saved;
    }

    final public function updatePriceIndex()
    {
        if ($this->get('id') < 1) {
            return;
        }
        $currencies = $this->commerce->getEnabledCurrencies();
        $hasCurrencies = [];

        /** @var comProductPriceIndex $priceIndex */
        foreach ($this->adapter->getIterator('comProductPriceIndex', ['product' => $this->get('id')]) as $priceIndex) {
            $cCode = $priceIndex->get('currency');
            // If the currency isn't enabled, remove the index
            if (!array_key_exists($cCode, $currencies)) {
                $priceIndex->remove();
                continue;
            }

            $regularPrice = $this->getPricing($currencies[$cCode])->getRegularPrice()->getInteger();
            if ($regularPrice !== $priceIndex->get('price')) {
                $priceIndex->set('price', $regularPrice);
                $priceIndex->save();
            }

            $hasCurrencies[] = $cCode;
        }

        foreach ($currencies as $code => $currency) {
            if (!in_array($code, $hasCurrencies, true)) {
                $regularPrice = $this->getPricing($currencies[$code])->getRegularPrice()->getInteger();

                $newIndex = $this->adapter->newObject('comProductPriceIndex');
                $newIndex->set('product', $this->get('id'));
                $newIndex->set('currency', $code);
                $newIndex->set('price', $regularPrice);
                $newIndex->save();
            }
        }
    }

    final protected function removePriceIndex()
    {
        /** @var comProductPriceIndex $idx */
        foreach ($this->adapter->getIterator('comProductPriceIndex', ['product' => $this->get('id')]) as $idx) {
            $idx->remove();
        }
    }

    public function remove(array $ancestors = array())
    {
        $this->removePriceIndex();
        return parent::remove($ancestors);
    }

    /**
     * Triggers a product related event. Accepts a product event name e.g. \Commerce::EVENT_PRODUCT_AFTER_UPDATE
     * @param string $event
     * @return void
     */
    public function triggerEvent(string $event)
    {
        $this->commerce->dispatcher->dispatch($event, new \modmore\Commerce\Events\Product($this));
    }
}
