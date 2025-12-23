<?php

use modmore\Commerce\Pricing\Interfaces\LabelledPriceInterface;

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
class comOrderItem extends comSimpleObject
{
    /**
     * The comStatus object of the order item
     *
     * @var comStatus
     */
    protected $status;

    /**
     * The comProduct instance. In rare cases, this can return false.
     *
     * @var comProduct|bool
     */
    protected $_product = false;

    /**
     * @var comTaxGroup|bool
     */
    protected $_taxGroup = false;

    /**
     * The Order instance this item belongs to. In some cases, this can be false as the item has not been
     * added to an order yet.
     *
     * @var comOrder
     */
    protected $order = false;

    /** @var comOrderItemTax[] */
    protected $_appliedTaxRows = [];

    /** @var array */
    public static $translatableFields = ['name', 'description'];

    public function getState()
    {
        return $this->getStatus()->getState();
    }


    public function isComplete()
    {
        return $this->getStatus()->getState() === comStatus::STATE_COMPLETED;
    }

    /**
     * @return comStatus
     */
    public function getStatus()
    {
        if (!$this->status) {
            $this->status = $this->adapter->getObject('comStatus', $this->get('status'));
        }
        if (!$this->status) {
            $this->status = $this->adapter->newObject('comStatus', array(
                'name' => 'Missing Status Record #' . $this->get('status'),
                'color' => '#ff0000',
                'state' => comStatus::STATE_DRAFT,
            ));
        }
        return $this->status;
    }

    public function setStatus(comStatus $status)
    {
        $this->status = $status;
        $this->set('status', $status->get('id'));
    }

    /**
     * @param comOrderItemAdjustment $adjustment
     * @param bool $recalculate
     * @return bool|int
     */
    public function addPriceAdjustment(comOrderItemAdjustment $adjustment, $recalculate = true)
    {
        $adjustment->set('currency', $this->get('currency'));
        $adjustment->set('item', $this->get('id'));

        $key = $adjustment->get('key');
        $condition = array('key' => $key, 'item' => $this->get('id'));
        if (!$adjustment->isNew()) {
            $condition['AND:id:!='] = $adjustment->get('id');
        }
        $existing = $this->adapter->getObject('comOrderItemAdjustment', $condition);
        if ($existing instanceof comOrderItemAdjustment) {
            $existing->remove();
        }

        if ($adjustment->get('sortorder') < 1) {
            $currentCount = $this->adapter->getCount('comOrderItemAdjustment', array('item' => $this->get('id')));
            $adjustment->set('sortorder', $currentCount);
        }

        if ($adjustment->save()) {
            return $recalculate ? $this->calculate() : true;
        }
        return false;
    }

    /**
     * Removes a price adjustment from this item by its key.
     *
     * @param string $key
     * @param bool $recalculate
     * @return bool
     */
    public function removePriceAdjustment($key, $recalculate = true)
    {
        $adjustment = $this->adapter->getObject('comOrderItemAdjustment', [
            'item' => $this->get('id'),
            'key' => $key,
        ]);

        if ($adjustment instanceof comOrderItemAdjustment) {
            $adjustment->remove();
            return $recalculate ? $this->calculate() : true;
        }
        return false;
    }

    /**
     * Set a value on the OrderItem object. Automatically re-calculates the total when changing the price or quantity.
     *
     * @param string $k
     * @param null $v
     * @param string $vType
     * @return bool
     */
    public function set($k, $v = null, $vType = '')
    {
        if ($k === 'price' && is_float($v)) {
            $v = (int)$v;
        }
        $return = parent::set($k, $v, $vType);

        switch ($k) {
            case 'price':
            case 'quantity':
                $this->calculate();
                break;

            case 'tax_group': // mostly for testing, ensure the tax group object doesn't get cached when it is changed
                $this->_taxGroup = false;
                break;
        }
        return $return;
    }

    public function get($k, $format = null, $formatTemplate = null)
    {
        $v = parent::get($k, $format, $formatTemplate);

        // Make sure that the delivery type is set on the order item, and get it from the product if not.
        if (is_string($k) && $k === 'delivery_type' && $v < 1 && $product = $this->getProduct()) {
            $dt = $product->getDeliveryType();
            if ($dt instanceof comDeliveryType) {
                $v = $dt->get('id');
                $this->set('delivery_type', $v);
            }
        }
        return $v;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->getTranslation('name');
    }

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->getTranslation('description');
    }

    /**
     * Sets product-based values into the object.
     *
     * @param comProduct $product
     * @todo consider making a call to a method on comProduct, passing the comOrderItem, so *products* can control
     * what data goes into the order items?
     */
    public function fromProduct(comProduct $product)
    {
        $dt = $product->getDeliveryType();
        $taxGroup = $product->getTaxGroup();
        $this->fromArray([
            'product' => $product->get('id'),
            'sku' => $product->getSku(),
            'name' => $product->getTranslation('name'),
            'name_primary' => $product->getPrimaryName(),
            'link' => $product->getLink(),
            'description' => $product->getTranslation('description'),
            'description_primary' => $product->getPrimaryDescription(),
            'image' => $product->getImage(),
            'delivery_type' => $dt instanceof comDeliveryType ? $dt->get('id') : $this->commerce->getOption('commerce.default_delivery_type'),
            'tax_group' => $taxGroup instanceof comTaxGroup ? $taxGroup->get('id') : $this->commerce->getOption('commerce.default_tax_group')
        ]);

        $pricing = $product->getPricing($this->getCurrency());
        $price = $pricing->getPriceForItem($this);

        // For prices with a label, add that
        if ($price instanceof LabelledPriceInterface) {
            $this->set('price_label', $price->getLabel());
        }

        $this->set('price', $price->getInteger());
        $this->set('regular_price', $price->hasPreviousPrice()
            ? $price->getPreviousPrice()->getInteger()
            : $pricing->getRegularPrice()->getInteger());

        if (count($product->_dirty) > 0) {
            $product->save();
        }
    }

    /**
     * Check if the price on the item is still correct. If it isn't, the item price is updated and
     * a log entry is added to the order log.
     *
     * @return void
     */
    public function checkProductPrice()
    {
        // If is_manual_price is set, we never check the product price
        if ($this->get('is_manual_price')) {
            return;
        }

        // Reset the product to make sure we fetch a fresh product object with last information
        $this->_product = false;
        if ($product = $this->getProduct()) {
            $pricing = $product->getPricing($this->getCurrency());
            $price = $pricing->getPriceForItem($this);

            $previousPrice = $this->get('price');
            if ($price->getInteger() !== $previousPrice) {
                $this->set('price', $price->getInteger());
                $this->set('regular_price', $price->hasPreviousPrice()
                    ? $price->getPreviousPrice()->getInteger()
                    : $pricing->getRegularPrice()->getInteger());

                // For prices with a label, update
                if ($price instanceof LabelledPriceInterface) {
                    $this->set('price_label', $price->getLabel());
                }

                if ($order = $this->getOrder()) {
                    $phs = [
                        'id' => $this->get('id'),
                        'name' => $this->get('name'),
                        'from' => $this->formatValue($previousPrice, 'financial'),
                        'to' => $price->format(),
                    ];
                    $order->log('commerce.item_price_changed', false, $phs);
                }
            }
        }
    }

    /**
     * Loads the relevant comProduct instance. If it can't be found, this returns false.
     *
     * @return bool|comProduct
     */
    public function getProduct()
    {
        if (!$this->_product) {
            $product = $this->adapter->getObject('comProduct', $this->get('product'));
            if ($product instanceof comProduct) {
                $this->_product = $product;
            }
        }
        return $this->_product;
    }

    /**
     * Loads the relevant comTaxGroup instance. If it can't be found, this returns false.
     *
     * @return bool|comTaxGroup
     */
    public function getTaxGroup()
    {
        if (!($this->_taxGroup instanceof comTaxGroup)) {
            $taxGroup = $this->adapter->getObject('comTaxGroup', ['id' => $this->get('tax_group')]);
            if ($taxGroup instanceof comTaxGroup) {
                $this->_taxGroup = $taxGroup;
            } elseif ($product = $this->getProduct()) {
                if ($taxGroup = $product->getTaxGroup()) {
                    $this->_taxGroup = $taxGroup;
                }
            }
        }
        return $this->_taxGroup;
    }

    /**
     * Calculate the total for this cart item
     *
     * @return int
     */
    public function calculate()
    {
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_BEFORE_CALCULATE, new \modmore\Commerce\Events\OrderItem($this));

        // Get and set the subtotal, shipping, and discount totals.
        $subtotal = $this->getSubtotal();
        $this->set('subtotal', $subtotal);
        $shipping = $this->getShipping();
        $this->set('shipping', $shipping);
        $discount = $this->getDiscount();
        $this->set('discount', $discount);

        // The total_before_tax is the "raw total" based just on cost + shipping - discount
        // This is predominantly used for the tax calculation, not meant for displaying
        // to the customer.
        $totalBeforeTax = $subtotal + $shipping - $discount;
        $this->set('total_before_tax', $totalBeforeTax);

        // Apply the taxes calculation, this will create comOrderItemTax records
        $this->calculateTaxes();

        // The tax calculation will return either:
        // - the tax to be added to the total_before_tax if commerce.tax_calculation = exclusive
        // - the portion of tax that was already included in total_before_tax
        $tax = $this->getTax();
        $this->set('tax', $tax);

        // The total starts with just being the subtotal + shipping - discount.
        $total = $subtotal + $shipping - $discount;

        // If tax is exclusive to the price, we add the tax to the total and set the
        // total_excluding_tax to the same as total_before_tax
        if ($this->commerce->isTaxExclusive()) {
            $totalExcludingTax = $totalBeforeTax;
            $total += $tax;
        }
        // If tax is inclusive to the price, the total_excluding_tax needs to be set to the
        // total_before_tax minus the taxes, before total_before_tax already included tax.
        // In this case the total is already correct.
        else {
            $totalExcludingTax = $totalBeforeTax - $tax;
        }

        // Set the total_ex_tax and total on the field
        $this->set('total_ex_tax', $totalExcludingTax);
        $this->set('total', $total);

        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_AFTER_CALCULATE, new \modmore\Commerce\Events\OrderItem($this));

        // Persist changes to the db
        $this->save();
        return $total;
    }

    /**
     * Calculates the tax rates for this particular order item.
     *
     * @return bool
     */
    public function calculateTaxes(): bool
    {
        // The applicable rates are provided by the RateProviders determine() method
        $applicableRates = $this->getApplicableTaxRates();

        // The applied rates is a collection of current comOrderItemTax records for the item
        $appliedTaxRows = $this->getAppliedItemTaxRows();

        // Create a new representation of applied tax rows; we'll fill this up and set it to $this->_appliedTaxRows at the end. Mostly matters for session items.
        $updatedAppliedTaxRows = [];

        /** @var int[] $appliedRateIDs */
        $appliedRateIDs = [];

        $inclusive = !$this->commerce->isTaxExclusive();

        /**
         * Fill a map of key/id => comTaxRate object for easy lookup
         *
         * @var comTaxRate[]
         */
        $applicableIDMap = [];
        foreach ($applicableRates as $rate) {
            $applicableIDMap[$rate->get('id')] = $rate;
        }

        /*
         * Loop over the **already applied** tax rows
         *
         * This section makes sure that:
         * - no-longer applicable comOrderItemTax records are removed if they no longer apply
         * - still applicable comOrderItemTax records have the accurate percentage, is_inclusive, and taxed_amount
         */
        foreach ($appliedTaxRows as $taxRow) {
            $taxRateId = $taxRow->get('tax_rate');

            if (!array_key_exists($taxRateId, $applicableIDMap)) {
                // Remove it from the item if it's no longer applicable
                $this->removeTaxRate($taxRateId);
            } else {
                // Update the percentage/taxed amount
                $rate = $applicableIDMap[$taxRateId];
                $taxRow->fromArray([
                    'percentage' => $rate->get('percentage'),
                    'is_inclusive' => $inclusive,
                    'taxed_amount' => $this->get('total_before_tax'),
                ]);
                $taxRow->save();
                $appliedRateIDs[] = $taxRateId;
                $updatedAppliedTaxRows[$taxRateId] = $taxRow;
            }
        }
        // set this here so that it can be added to if there are any that are _new_ instead of _updated_
        $this->_appliedTaxRows = $updatedAppliedTaxRows;

        /*
         * Loop over the **applicable** tax rows to add what is not yet stored
         */
        foreach ($applicableRates as $rate) {
            $taxRateId = $rate->get('id');
            if (!in_array($taxRateId, $appliedRateIDs, true)) {
                $taxRow = $this->adapter->newObject('comOrderItemTax');
                $taxRow->fromArray([
                    'currency' => $this->get('currency'),
                    'tax_rate' => $rate->get('id'),
                    'percentage' => $rate->get('percentage'),
                    'is_inclusive' => $inclusive,
                    'taxed_amount' => $this->get('total_before_tax'),
                    'item' => $this->get('id') ?? 0,
                    'order' => (int)$this->get('order'),
                ]);
                // Don't save a tax row for an order item that hasn't been persisted (yet).
                if (!$this->isNew()) {
                    $taxRow->save();
                }
                $this->_appliedTaxRows[$taxRateId] = $taxRow;
            }
        }

        return true;
    }

    /**
     * @return \comOrderItemTax[]
     */
    public function getAppliedItemTaxRows()
    {
        if (count($this->_appliedTaxRows) === 0 && $this->get('id') > 0) {
            $rows = (array)$this->adapter->getCollection('comOrderItemTax', ['item' => $this->get('id')]);
            foreach ($rows as $row) {
                $this->_appliedTaxRows[$row->get('tax_rate')] = $row;
            }
        }

        return $this->_appliedTaxRows;
    }

    /**
     * @return \comTaxRate[]
     */
    public function getApplicableTaxRates()
    {
        if (!$this->getOrder()) {
            $this->adapter->log(3, 'Could not load order for item ' . $this->toJSON());
            return [];
        }

        $taxGroup = $this->getTaxGroup();
        if (!$taxGroup) {
            $this->adapter->log(2, 'Could not load tax group for item ' . $this->toJSON());
            return [];
        }

        $rule = $taxGroup->findApplicableRule($this->order);
        if (!$rule) {
            $this->adapter->log(2, 'No rules apply to the current order ' . $this->toJSON() . ' in tax group ' . $taxGroup->get('name'));
            return [];
        }

        $provider = $rule->getRateProvider();
        if (!$provider) {
            $this->adapter->log(1, 'Cannot load RateProvider instance for rule #' . $rule->get('id'));
            return [];
        }

        // Calculate the actual rates
        $provider->setOrder($this->order);
        if ($this->order->hasAddress()) {
            $provider->setAddress($this->order->getBillingAddress());
        } else {
            $provider->setAddress($this->order->getExpectedAddress());
        }
        $provider->setItem($this);

        return $provider->determine();
    }

    /**
     * Adds a tax rate to this item. If there's already a tax record added to the order item with the same tax rate,
     * its percentage will override that of the already stored object.
     *
     * The tax amount is automatically calculated in comTaxRate->set.
     *
     * To add multiple different tax rates to the order item, ensure they are different comTaxRate records.
     *
     * @param comTaxRate $rate
     * @return bool
     * @final
     * @deprecated Tax Rates are no longer added with addTax, instead the logic is consolidated for finer control in calculateTaxes().
     */
    public function addTax(comTaxRate $rate)
    {
        $this->adapter->log(1, '[Commerce] Deprecated method comOrderItem->addTax called, this method no longer does anything and will be removed in v2.0.');
        return true;
    }

    /**
     * Sums up the comOrderItemTax records for this item to return the total tax amount.
     *
     * @return int
     */
    public function getTax(): int
    {
        $tax = 0;
        foreach ($this->getAppliedItemTaxRows() as $rate) {
            $tax += $rate->get('tax_amount');
        }
        $this->set('tax', $tax);
        return $tax;
    }

    /**
     * @param int $rateID the ID of the comTaxRate to remove
     */
    public function removeTaxRate(int $rateID): void
    {
        foreach ($this->_appliedTaxRows as $idx => $applied) {
            if ($applied->get('tax_rate') === $rateID) {
                $applied->remove();
                unset($this->_appliedTaxRows[$idx]);
            }
        }
    }

    /**
     * Calculates the subtotal for this cart item. This takes into account the price and quantity, but also any
     * "Extra" price adjustments that may be set by a module.
     *
     * @return int
     */
    public function getSubtotal()
    {
        // Basic subtotal: quantity x current price
        $quantity = $this->get('quantity');
        $price = $this->get('price');
        $subtotal = (int)ceil($quantity * $price);
        $this->set('subtotal_before_extra', $subtotal);

        // Apply price adjustments; extra fees on top of the subtotal
        $extra = $this->calculatePriceAdjustments('comOrderItemExtraAdjustment', $subtotal, $quantity);
        $this->set('extra', $extra);

        return $subtotal + $extra;
    }

    /**
     * Provided the type of comOrderItemAdjustment (i.e. comOrderItemDiscountAdjustment or comOrderItemExtraAdjustment)
     * this method will calculate the total adjustment that needs to be applied to the item.
     *
     * @param string $classKey
     * @param int $subtotal
     * @param int $quantity
     * @return int
     */
    public function calculatePriceAdjustments(string $classKey, int $subtotal, int $quantity): int
    {
        $changes = 0;
        $adjustments = $this->getPriceAdjustments($classKey);
        foreach ($adjustments as $adjustment) {
            $adjustmentChange = 0;
            if ($extra = $adjustment->get('price_change')) {
                if ($adjustment->get('price_change_per_quantity')) {
                    $adjustmentChange += ($extra * $quantity);
                } else {
                    $adjustmentChange += $extra;
                }
            }

            if ($extraPercent = $adjustment->get('price_change_percentage')) {
                $adjustmentChange += (int)round($subtotal / 100 * $extraPercent);
            }
            $adjustment->set('total_change', $adjustmentChange);
            $adjustment->save();

            $changes += $adjustmentChange;
        }

        return (int)$changes;
    }

    /**
     * Provided the type of comOrderItemAdjustment (i.e. comOrderItemDiscountAdjustment or comOrderItemExtraAdjustment)
     * this method will retrieve all price adjustments for this order item ready to process.
     *
     *
     * @param string $classKey
     * @return comOrderItemAdjustment[]
     */
    public function getPriceAdjustments(string $classKey): array
    {
        $c = $this->adapter->newQuery('comOrderItemAdjustment');
        $c->where([
            'item' => $this->get('id'),
            'class_key:IN' => array_values(array_merge(
                [$classKey],
                $this->adapter->getDescendants($classKey)
            )),
        ]);
        $c->sortby('sortorder', 'ASC');

        return (array)$this->adapter->getCollection('comOrderItemAdjustment', $c);
    }


    /**
     * Calculates the per-item shipping costs. Doesn't do anything out of the box, but available for overriding.
     *
     * @return int
     */
    public function getShipping()
    {
        return $this->get('shipping');
    }

    /**
     * Calculates the per-item discount. Sums up the comOrderItemDiscountAdjustment records for this item.
     *
     * @return int
     */
    public function getDiscount()
    {
        // No discount by default
        $total = 0;

        // Discounts applied by modules
        $total += $this->calculatePriceAdjustments('comOrderItemDiscountAdjustment', $this->get('subtotal'), $this->get('quantity'));

        return $total;
    }

    /**
     * @return int
     */
    public function getTotal()
    {
        return $this->get('total');
    }

    /**
     * @return comOrder|false
     */
    public function getOrder()
    {
        if ($this->order instanceof comOrder) {
            return $this->order;
        }

        if ($this->get('order') > 0) {
            $order = $this->adapter->getObject('comOrder', $this->get('order'));
            if ($order instanceof comOrder) {
                $this->order = $order;
            }
        } else {
            $this->order = comOrder::loadUserOrder($this->commerce);
        }

        return $this->order;
    }

    /**
     * @param comOrder $order
     * @return $this
     */
    public function setOrder(comOrder $order)
    {
        $this->order = $order;
        if ($order->get('id') > 0) {
            $this->set('order', $order->get('id'));
        }
        return $this;
    }
}
