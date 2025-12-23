<?php

use modmore\Commerce\Events\Transaction;
use modmore\Commerce\Order\Field\FieldInterface;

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
class comOrder extends comSimpleObject
{
    /**
     * The different order states
     */
    public const STATE_UNKNOWN = 'unknown'; // comOrder
    public const STATE_CART = 'draft'; // comCartOrder
    public const STATE_PROCESSING = 'processing'; // comProcessingOrder
    public const STATE_COMPLETED = 'completed'; // comCompletedOrder
    public const STATE_CANCELLED = 'cancelled'; // comCancelledOrder


    public const PAYMENT_STATUS_UNPAID = 'unpaid';
    public const PAYMENT_STATUS_AUTHORIZED = 'authorized';
    public const PAYMENT_STATUS_PARTIALLY_PAID = 'partially_paid';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_PENDING_REFUND = 'pending_refund';
    public const PAYMENT_STATUS_PARTIALLY_REFUNDED = 'partially_refunded';
    public const PAYMENT_STATUS_REFUNDED = 'refunded';

    /**
     * Origin of the order
     */
    public const ORIGIN_MANUAL = 'manual';
    public const ORIGIN_CHECKOUT = 'checkout';
    public const ORIGIN_SUBSCRIPTION = 'subscription';

    /**
     * Constants related to comOrder::loadUserCart and comOrder::persistOrderToSession
     */
    public const SESSION_NAME = 'commerce_order_id';
    public const COOKIE_NAME = 'commerce_order_id';

    protected $cacheOptions = array(
        xPDO::OPT_CACHE_KEY => 'commerce_carts'
    );

    /**
     * The cached comStatus object; use $this->getStatus to fetch it safely.
     *
     * @var comStatus
     */
    public $status;

    /**
     * Internal cache of items in the order. Do not use directly, instead use $this->getItems which has finer
     * control over caching.
     *
     * @var comOrderItem[]
     */
    protected $_items = array();
    /**
     * Internal cache of addresses for the order. Do not use directly, instead call $this->getAddresses().
     *
     * @var comOrderAddress[]
     */
    protected $_addresses = [];
    /**
     * Internal cache of shipments for the order. Do not use directly, instead call $this->getShipments().
     *
     * @var comOrderShipment[]
     */
    protected $_shipments = [];

    /**
     * Internal cache of invoices for the order. Do not use directly, instead call $this->getInvoices().
     *
     * @var \comInvoice[]
     */
    protected $_invoices = [];

    /**
     * @var modUser|null
     */
    protected $_user;

    /**
     * Takes care of loading the currently active order.
     *
     * By default, the order ID is stored in the session or cookie (or both). As sessions are harder to tamper compared
     * to cookies, sessions override cookie values.
     *
     * If it is unable of loading a current order (which includes when the order is not in state CART or PROCESSING), it
     * will create a new order object.
     *
     * @param Commerce $commerce
     * @return comOrder
     */
    public static function loadUserOrder(\Commerce $commerce)
    {
        $orderId = false;
        $order = false;

        if (isset($_SESSION[self::SESSION_NAME]) && $_SESSION[self::SESSION_NAME] > 0) {
            // Check the session for an ID
            $orderId = (int)$_SESSION[self::SESSION_NAME];
            $order = $commerce->adapter->getObject(comOrder::class, [
                'id' => $orderId,
                'test' => $commerce->isTestMode(),
            ]);
        } elseif (isset($_COOKIE[self::COOKIE_NAME]) && !empty($_COOKIE[self::COOKIE_NAME])) {
            // Check the cookies for a more complex secret
            $orderSecret = (string)$_COOKIE[self::COOKIE_NAME];
            $order = $commerce->adapter->getObject(comOrder::class, [
                'secret' => $orderSecret,
                'test' => $commerce->isTestMode(),
            ]);
        }

        // Make sure we have a valid comOrder class
        if (!($order instanceof comOrder)) {
            $order = comSessionCartOrder::loadUserOrder($commerce);
        }

        // Only allow loading orders from a session or cookie if it's a cart or freshly created order
        if (!in_array($order->getState(), [self::STATE_CART, self::STATE_PROCESSING], true)) {
            $order = comSessionCartOrder::loadUserOrder($commerce);
        }

        // Make sure test, currency, and status are set
        $order->set('test', $commerce->isTestMode());
        if ($order->get('currency') === '') {
            $order->set('currency', $order->getCurrency()->get('alpha_code'));
        }
        if ($order->get('status') < 1) {
            $order->set('status', $commerce->getOption('commerce.draft_status'));
        }
        if ($commerce->wctx instanceof modContext || $commerce->wctx instanceof \MODX\Revolution\modContext) {
            $order->set('context', $commerce->wctx->get('key'));
        }

        // Load its items into memory
        $order->getItems();

        // Associate with user
        if (($user = $commerce->adapter->getUser()) && $user->get('id') > 0) {
            $order->set('user', $user->get('id'));

            // Automatically selected the last used address stored to the customers' profile if no addresses have been provided
            if (!$order->hasAddress() && $commerce->getBooleanOption('commerce.checkout_autoselect_user_address', null, true)) {
                foreach (['billing', 'shipping'] as $type) {
                    $c = $commerce->adapter->newQuery(comAddress::class);
                    $c->where([
                        'type' => $type,
                        'user' => $user->get('id')
                    ]);
                    $c->sortby('last_used');
                    $c->sortby('id', 'DESC');
                    /** @var comAddress|null $lastUsedAddress */
                    if ($lastUsedAddress = $commerce->adapter->getObject(comAddress::class, $c)) {
                        $order->addAddress($lastUsedAddress, $type);
                    }
                }
            }
        }
        return $order;
    }

    /**
     * Writes the order ID to a session variable and cookie so it can be retrieved again with self::loadUserOrder.
     *
     * @return bool
     */
    public function persistOrderIdToSession()
    {
        // Only allow persisting orders to session or cookie if it's a cart or freshly created order
        if (!in_array($this->getState(), [self::STATE_CART, self::STATE_PROCESSING], true)) {
            return false;
        }

        // Make sure the order is saved, otherwise we wont have an ID
        if ($this->isNew()) {
            if (!$this->save()) {
                return false;
            }
        }

        // Get the ID
        $id = $this->get('id');
        if ($id < 1) {
            return false;
        }

        // Assign the ID to the session. Sessions are handled by MODX.
        $_SESSION[self::SESSION_NAME] = $id;

        // Set a cookie with the order secret. We use both sessions and cookies to allow the cart to live beyond
        // a session timeout (default 1 week).
        $cookieDomain = $this->adapter->getOption('session_cookie_domain', null, '');
        $cookiePath = $this->adapter->getOption('session_cookie_path', null, MODX_BASE_URL);
        if (empty($cookiePath)) {
            $cookiePath = $this->adapter->getOption('base_url', null, MODX_BASE_URL);
        }
        $cookieSecure = (bool) $this->adapter->getOption('session_cookie_secure', null, false);
        $cookieHttpOnly = true; // we don't want this configurable becase non-http-only is a bad idea
        $cookieLifetime = (int) $this->adapter->getOption('session_cookie_lifetime', null, 0);
        $cookieExpiration = time() + $cookieLifetime;
        if (!headers_sent()) {
            $secret = $this->getSecret();
            setcookie(self::COOKIE_NAME, $secret, $cookieExpiration, $cookiePath, $cookieDomain, $cookieSecure, $cookieHttpOnly);
        } elseif ($this->commerce->getMode() !== Commerce::MODE_UNIT_TEST) {
            $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce] Could not set cookie ' . self::COOKIE_NAME . ' with the order id because headers were already sent!');
        }

        return true;
    }

    /**
     * The opposite of persistOrderIdToSession, this unsets cookies and session info pointing the customer to this order
     */
    public function forgetOrderId()
    {
        // Unset the session ID
        $_SESSION[self::SESSION_NAME] = 0;
        unset($_SESSION[self::SESSION_NAME]);

        if (array_key_exists(self::COOKIE_NAME, $_COOKIE)) {
            unset($_COOKIE[self::COOKIE_NAME]);
        }

        // Unset the cookie as well
        $cookieDomain = $this->adapter->getOption('session_cookie_domain', null, '');
        $cookiePath = $this->adapter->getOption('session_cookie_path', null, MODX_BASE_URL);
        if (empty($cookiePath)) {
            $cookiePath = $this->adapter->getOption('base_url', null, MODX_BASE_URL);
        }
        $cookieSecure = (bool) $this->adapter->getOption('session_cookie_secure', null, false);
        $cookieHttpOnly = true; // we don't want this configurable becase non-http-only is a bad idea
        if (!headers_sent()) {
            setcookie(self::COOKIE_NAME, '', time() - 3600, $cookiePath, $cookieDomain, $cookieSecure, $cookieHttpOnly);
        } else {
            $this->adapter->log(modX::LOG_LEVEL_ERROR, '[Commerce] Could not unset cookie ' . self::COOKIE_NAME . ' with the order id because headers were already sent!');
        }
    }

    /**
     * Gets the user this order is associated with.
     *
     * @return modUser|null
     */
    public function getUser()
    {
        if ($this->_user) {
            return $this->_user;
        }

        if ($this->get('user') > 0) {
            $user = $this->adapter->getObject('modUser', [
                'id' => $this->get('user'),
            ]);
            if ($user) {
                $this->_user = $user;
                return $this->_user;
            }
        }
        return null;
    }

    /**
     * Grabs an array of comOrderItem objects belonging to the order. Automatically cached.
     *
     * @param bool $loadFromCache
     * @param bool $updateCache
     * @return comOrderItem[]
     */
    public function getItems($loadFromCache = true, $updateCache = true)
    {
        $cacheKey = 'orders_' . $this->getCacheKey() . '_items';
        // Only if we allow getItems to be cached, we attempt to read from $_items or the cache file
        if ($loadFromCache) {
            // Handy in-memory cache
            if (!empty($this->_items) || $this->isNew()) {
                return $this->_items;
            }

            // Try to load it from cache. This is stored as "5_items" where "5" is the cart ID.
            $cached = $this->readCache($cacheKey);
            if (!empty($cached)) {
                $this->_items = $this->restoreCollectionFromCache($cached);
            }
        }

        // If loading from cache didn't result in any items, or $cacheable was false, we fetch it from the database.
        if (!$loadFromCache || empty($this->_items)) {
            // Grab the collection and assign to the internal $_items array
            $this->_items = $this->_getItems();

            // Loop over the items to prepare them for writing to the cache for future requests
            $cache = array();
            foreach ($this->_items as $object) {
            /** @var comSimpleObject $object */
                $cache[] = $object->prepareForCache();
            }

            // If we have results, we write the cache.
            if ($updateCache) {
                $this->writeCache($cache, $cacheKey);
            }
        }
        return $this->_items;
    }

    /**
     * Actually loads the items from the database for $this->getItems
     *
     * @return comOrderItem[]|null
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _getItems()
    {
        $c = $this->adapter->newQuery(comOrderItem::class);
        $c->select(comOrderItem::class . '.*');
        $c->where([
            comOrderItem::class . '.order' => $this->get('id'),
        ]);
        $c->sortby('idx', 'ASC');
        return $this->adapter->getCollection(comOrderItem::class, $c);
    }

    /**
     * Gets all transactions for this order.
     *
     * @return comTransaction[]
     */
    public function getTransactions()
    {
        $c = $this->adapter->newQuery('comTransaction');
        $c->where([
            'order' => $this->get('id')
        ]);
        $c->sortby('completed_on', 'DESC');
        $c->sortby('created_on', 'DESC');
        return $this->adapter->getCollection('comTransaction', $c);
    }

    /**
     * Returns the current transaction. This is a transaction that has a status of NEW or PROCESSING, in other words
     * one that does not yet have a clear status. This should be used by the checkout to make sure only one
     * transaction is done at the same time.
     *
     * @return comTransaction|null
     */
    public function getCurrentTransaction()
    {
        $transactions = $this->getTransactions();
        foreach ($transactions as $transaction) {
            if (in_array($transaction->get('status'), [comTransaction::STATUS_PROCESSING], true)) {
                return $transaction;
            }
        }
        return null;
    }

    /**
     * Adds a comOrderItem object to the order.
     *
     * @param comOrderItem $item
     * @param bool|int $idx
     * @param bool $calculate
     */
    public function addItem(comOrderItem $item, $idx = false, $calculate = true)
    {
        if (empty($this->_items)) {
            $this->getItems();
        }

        if ($this->isNew()) {
            $this->save();
        }

        $item->setOrder($this);
        $item->set('idx', $this->getUniqueIdx($idx));
        $item->set('currency', $this->getCurrency()->get('alpha_code'));

        $this->_items[] = $item;

        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_BEFORE_ADD, new \modmore\Commerce\Events\OrderItem($item));

        if ($item->save()) {
            if ($calculate) {
                // Refresh the cache
                $this->getItems(false);
                // Recalculate totals
                $this->calculate();
            }

            // Fire the EVENT_ITEM_ADDED event that only triggers when an item was added
            // This is different from the BEFORE/AFTER calculated events, however this event can still be called
            // repeatedly in the case of rebuilding a cart from cache.
            $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_ADDED, new \modmore\Commerce\Events\OrderItem($item));

            // Persist the order
            $this->save();
        } else {
            $this->adapter->log(xPDO::LOG_LEVEL_ERROR, '[Commerce] Unable to save OrderItem for Order #' . $this->get('id') . ' with details: ' . $item->toJSON(), '', __METHOD__, __FILE__, __LINE__);
        }
    }

    /**
     * Updates the quantity of an item in the cart, firing relevant events and recalculating the order.
     *
     * @param comOrderItem $item
     * @param int $quantity
     */
    public function updateItemQuantity(comOrderItem $item, $quantity = 1)
    {
        if ($quantity >= 1) {
            // If the quantity is at least 1, update the order item
            if ($item->get('quantity') !== $quantity) {
                $this->log('commerce.log.item_quantity_changed', false, [
                    'id' => $item->get('id'),
                    'name' => $item->get('name'),
                    'quantity_before' => $item->get('quantity'),
                    'quantity_after' => $quantity
                ]);
                $item->set('quantity', $quantity);
                $item->save();

                // Refresh the cache and recalculate
                $this->getItems(false);
                $this->calculate();

                // Fire an event for modules to hook in to quantity changes
                $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_UPDATED, new \modmore\Commerce\Events\OrderItem($item));
            }
        } else {
            // Otherwise, remove the item entirely
            $this->removeItem($item);
        }
    }

    public function removeItem(comOrderItem $item)
    {
        $this->log('commerce.log.item_removed', false, ['id' => $item->get('id'), 'name' => $item->get('name'), 'quantity' => $item->get('quantity')]);

        // Fire an event for modules to hook in to item removals, this happens before the item is removed so it can access the order and quantity still.
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDERITEM_REMOVED, new \modmore\Commerce\Events\OrderItem($item));

        // Marking order = 0 and quantity = 0 here makes sure items still in memory can see it's nulled
        $item->set('order', 0);
        $item->set('quantity', 0);
        // Removing the object from the database
        $item->remove();

        $this->getItems(false);
        $this->getShipments(true);
        $this->calculate();
    }


    /**
     * Calculates the various totals for the order. Most of the logic is handled elsewhere.
     *
     * @param bool $updateObject
     * @param bool $recalculateRelated Set to false to only calculate order totals, and not items/shipments
     * @return int
     */
    public function calculate(bool $updateObject = true, bool $recalculateRelated = true)
    {
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_BEFORE_CALCULATE, new \modmore\Commerce\Events\Order($this));

        $subtotal = 0;
        $totalBeforeTax = 0;
        $totalExTax = 0;
        $totalTax = 0;
        $totalShipping = 0;
        $totalTransaction = 0;
        $totalQuantity = 0;
        $totalDiscount = 0;
        $totalAuthorized = 0;
        $totalPaid = 0;
        $totalRefunded = 0;

        // Basic check if we need to double-check product prices: order state is still cart and order is not yet paid
        $checkProductPrices = !$this->isPaid() && $this->getState() === self::STATE_CART;

        // Get the related transactions to summarise the total transaction fee and amount already paid.
        // This also updates $checkProductPrices to avoid changing prices after a transaction has begun
        $transactions = $this->getTransactions();
        foreach ($transactions as $transaction) {
            $status = $transaction->get('status');
            $amount = $transaction->get('amount');

            // Anything over NEW is counted as an active transaction, and we grab the fee for those.
            // If a transaction failed or was cancelled, the user will be prompted to choose a different payment
            // method, which will create a new transaction with a status of new.
            //
            // We also prevent product prices from changing when there's an active transaction. This may otherwise
            // cause order completion issues if a product price changed while the customer was in a hosted checkout
            // or when a slow payment gateway (eg bank transfer) was doing its thing.
            //
            // Failed and cancelled statuses have a *lower* status integer.
            if (
                in_array($status, [
                comTransaction::STATUS_AUTHORIZED,
                comTransaction::STATUS_PROCESSING,
                comTransaction::STATUS_COMPLETED,
                ], true)
            ) {
                $totalTransaction += $transaction->get('fee');
                $checkProductPrices = false;
            }

            // If the status is also COMPLETED, we grab the paid/refunded amount.
            if ($status === comTransaction::STATUS_COMPLETED) {
                if ($amount >= 0) {
                    $totalPaid += $amount;
                } else {
                    $totalRefunded += abs($amount);
                }
            }
            // Authorizations are confirmed - but not yet paid transactions.
            elseif ($status === comTransaction::STATUS_AUTHORIZED) {
                $totalAuthorized += $amount;
            }
        }

        // Force the cache to refresh
        $items = $this->getItems(false);
        foreach ($items as $item) {
            if ($recalculateRelated) {
                // Check the prices are still accurate
                if ($checkProductPrices) {
                    $item->checkProductPrice();
                }
                $item->calculate();
            }

            // Increase the totals on the cart
            $subtotal += $item->get('subtotal');
            $totalBeforeTax += $item->get('total_before_tax');
            $totalExTax += $item->get('total_ex_tax');
            $totalTax += $item->get('tax');
            $totalShipping += $item->get('shipping');
            $totalDiscount += $item->get('discount');

            // Don't increment total quantity if it's a fixed price coupon
            if (!$item->getProperty('is_fixed_coupon')) {
                $totalQuantity += $item->get('quantity');
            }
        }

        // Add the order-based shipping costs (from shipments) to the shipping total
        $shipments = $this->getShipments();
        foreach ($shipments as $shipment) {
            if ($recalculateRelated) {
                $shipment->calculate();
            }

            $totalBeforeTax += $shipment->get('fee');
            $totalExTax += $shipment->get('fee_ex_tax');
            $totalTax += $shipment->get('tax_amount');
            if ($this->commerce->isTaxExclusive()) { // @todo is this correct? #489 suggested flipping logic
                $totalShipping += $shipment->get('fee_ex_tax');
            } else {
                $totalShipping += $shipment->get('fee_incl_tax');
            }
        }

        // Sum it all up!
        if ($this->commerce->isTaxExclusive()) {
            $total = $subtotal + $totalTax + $totalShipping + $totalTransaction - $totalDiscount;
        } else {
            $total = $subtotal + $totalShipping + $totalTransaction - $totalDiscount;
        }
        $totalDue = $total - $totalPaid + $totalRefunded;

        if ($updateObject) {
            $this->set('subtotal', $subtotal);
            $this->set('tax', $totalTax);
            $this->set('shipping', $totalShipping);
            $this->set('discount', $totalDiscount);
            $this->set('transaction', $totalTransaction);
            $this->set('total_before_tax', $totalBeforeTax);
            $this->set('total_ex_tax', $totalExTax);
            $this->set('total', $total);
            $this->set('total_authorized', $totalAuthorized);
            $this->set('total_paid', $totalPaid);
            $this->set('total_refunded', $totalRefunded);
            $this->set('total_due', $totalDue);
            $this->set('total_quantity', $totalQuantity);
            $this->set('payment_status', $this->getPaymentStatus());
            $this->save();
        }

        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_AFTER_CALCULATE, new \modmore\Commerce\Events\Order($this));
        return $total;
    }

    /**
     * Returns one of the PAYMENT_STATUS_* constants indicating the overall status of the payment for this order.
     *
     * @return string
     */
    public function getPaymentStatus(): string
    {
        // If total_due is less than 0, that means the customer paid more than what they owe
        // That can only really happen if the order items changed, and need to be refunded
        if ($this->get('total_due') < 0) {
            return self::PAYMENT_STATUS_PENDING_REFUND;
        }

        // If total_paid is larger than 0, the customer made payment
        if ($this->get('total_paid') > 0) {
            // If total_paid is equal to/bigger than the total, that means it was fully paid. Otherwise, partially.
            $paymentStatus =
                $this->get('total_paid') >= $this->get('total')
                    ? self::PAYMENT_STATUS_PAID
                    : self::PAYMENT_STATUS_PARTIALLY_PAID;

            // If we have refunds (negative transactions), we also check if the full payment was refunded, or only part of it
            // Refund statuses take precedent over paid.
            if ($this->get('total_refunded') > 0) {
                $paymentStatus =
                    $this->get('total_refunded') >= $this->get('total_paid')
                        ? self::PAYMENT_STATUS_REFUNDED
                        : self::PAYMENT_STATUS_PARTIALLY_REFUNDED;
            }

            return $paymentStatus;
        }

        // Not due for a refund, not paid, not refunded either... only then we look at authorizations
        if ($this->get('total_authorized') > 0) {
            return self::PAYMENT_STATUS_AUTHORIZED;
        }

        // Awaiting payment
        return self::PAYMENT_STATUS_UNPAID;
    }

    /**
     * Gets the chosen shipping method for this order.
     *
     * @deprecated Shipping is handled with comOrderShipment objects, this will not work for new orders
     * @return bool|comShippingMethod
     */
    public function getShippingMethod()
    {
        $methodId = $this->get('shipping_method');
        if ($methodId > 0) {
            $method = $this->adapter->getObject('comShippingMethod', $methodId);
            if ($method instanceof comShippingMethod) {
                return $method;
            }
        }
        return false;
    }

    /**
     * @param comAddress $userAddress
     * @param string $type
     * @return comOrderAddress
     */
    public function createOrderAddressFromUserAddress(comAddress $userAddress, $type = 'billing')
    {
        if ($this->isNew()) {
            $this->save();
        }

        $userAddress->set('last_used', time());
        $userAddress->save();

        if ($userAddress->isNew()) {
            $userAddress->save();
        }

        /** @var comOrderAddress $address */
        $address = $this->adapter->getObject('comOrderAddress', [
            'order' => $this->get('id'),
            'type' => $type,
        ]);
        if (!$address) {
            $address = $this->adapter->newObject('comOrderAddress');
            $address->fromArray([
                'order' => $this->get('id'),
                'type' => $type,
            ]);
        }

        $address->fromUserAddress($userAddress);

        if (!$address->save()) {
            $this->adapter->log(xPDO::LOG_LEVEL_ERROR, '[Commerce] Unable to save comOrderAddress for Order #' . $this->get('id') . ' with details: ' . $address->toJSON(), '', __METHOD__, __FILE__, __LINE__);
        }

        return $address;
    }

    /**
     * Adds a comAddress to the order, automatically creating the comOrderAddress record.
     *
     * @param comOrderAddress|comAddress $address
     * @param string $type billing or shipping
     */
    public function addAddress($address, $type = 'billing')
    {
        if ($address instanceof comAddress) {
            $address = $this->createOrderAddressFromUserAddress($address, $type);
        }

        if ($this->isNew()) {
            $this->save();
        }

        $address->set('type', $type);
        $address->set('order', $this->get('id'));
        $address->save();

        $typeLexicon = $this->adapter->lexicon('commerce.' . $address->get('type') . '_address');
        $this->log('commerce.log.address_added', false, ['type' => $typeLexicon]);

        // Update the internal cache
        $this->getOrderAddresses(false);

        // Fire the ADDRESS_ADDED event that triggers when an address is added to the order.
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_ADDRESS_ADDED, new \modmore\Commerce\Events\Address($address));
        // Also re-calculate the order; a change in address could affect pricing/taxes
        $this->calculate(true);
    }

    /**
     * Checks if there is at least one address assigned to the order.
     *
     * @return bool
     */
    public function hasAddress()
    {
        $addresses = $this->getOrderAddresses();
        return (count($addresses) > 0);
    }

    public function getAddress($type)
    {
        switch ($type) {
            case 'billing':
                return $this->getBillingAddress(true);

            case 'shipping':
                return $this->getShippingAddress(true);
        }

        $this->adapter->log(2, 'Unrecognised address type "' . $type . "' passed to comOrder->getAddress");
        return false;
    }

    /**
     * Returns all comOrderAddress instances for the current order.
     *
     * @param bool $cached
     * @return array|comOrderAddress[]
     */
    public function getOrderAddresses($cached = true)
    {
        if (!$cached || count($this->_addresses) === 0) {
            $collection = $this->adapter->getCollection('comOrderAddress', ['order' => $this->get('id')]);
            $this->_addresses = is_array($collection) ? $collection : [];
        }
        return $this->_addresses;
    }

    /**
     * Gets the billing address if available.
     *
     * @param bool $strict When false (default), this will return the shipping address object if a billing address isn't available
     * @return false|comOrderAddress
     */
    public function getBillingAddress($strict = false)
    {
        $addresses = $this->getOrderAddresses();
        foreach ($addresses as $address) {
            if ($address->get('type') === 'billing') {
                return $address;
            }
        }
        if (!$strict && count($addresses) > 0) {
            return reset($addresses);
        }
        return false;
    }

    /**
     * Gets the shipping address if available.
     *
     * @param bool $strict  When false (default), this will return the billing address object if a shipping address isn't available
     * @return false|comOrderAddress
     */
    public function getShippingAddress($strict = false)
    {
        $addresses = $this->getOrderAddresses();
        foreach ($addresses as $address) {
            if ($address->get('type') === 'shipping') {
                return $address;
            }
        }
        if (!$strict && count($addresses) > 0) {
            return reset($addresses);
        }
        return false;
    }

    /**
     * Removes a specific address type from the order. Updates internal cache.
     *
     * @param string $type "billing" or "shipping"
     */
    public function removeAddressType($type)
    {
        $addresses = $this->getOrderAddresses();
        foreach ($addresses as $address) {
            if ($address->get('type') === $type) {
                $address->set('order', 0);
                $address->remove();
            }
        }
        // Update internal address cache
        $this->getOrderAddresses(false);
    }

    /**
     * Adds a Transaction to the order. Preferred over using addMany directly for automatic and future-friendly handling.
     *
     * @param comTransaction $transaction
     * @return bool
     */
    public function addTransaction(comTransaction $transaction)
    {
        $transaction->set('currency', $this->getCurrency()->get('alpha_code'));
        $transaction->set('order', $this->get('id'));
        if ($transaction->save()) {
            $this->calculate();
            $this->save();
            $this->commerce->dispatcher->dispatch(Commerce::EVENT_TRANSACTION_CREATED, new Transaction($transaction));
            return true;
        }
        return false;
    }

    /**
     * Updates the status on the order, creating a Log item in the process.
     * Not to be called from outside the Order classes.
     *
     * @param $status
     */
    protected function setStatus($status)
    {
        $this->set('status', $status);
        $this->set('status_updated_on', time());
        $this->set('status_updated_by', $this->commerce->getCurrentUserId());

        $log = $this->adapter->newObject('comOrderLog');
        $log->fromArray(
            array(
                'created_on' => time(),
                'public' => true,
                'notified' => false,
                'new_status' => $status
            )
        );
        $this->addMany($log, 'Logs');
    }

    /**
     * When saving, make sure to set some basic stuff.
     *
     * @todo Similar to the fix to MoreGallery, make sure this only sets values that are _not_ already set
     *
     * @param null $cacheFlag
     * @return bool
     */
    public function save($cacheFlag = null)
    {
        $this->setTimeAndUserFlags();
        return parent::save($cacheFlag);
    }

    final protected function setTimeAndUserFlags()
    {
        $user = $this->commerce->getCurrentUserId();
        if ($this->isNew()) {
            $this->set('created_on', time());
            $this->set('created_by', $user);
        } else {
            $this->set('last_updated_on', time());
            $this->set('last_updated_by', $user);
        }
    }

    /**
     * Check if the order is paid (or refunded) in full.
     *
     * Required for moving an order from Processing to Complete state.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return $this->get('total_due') === 0;
    }

    /**
     * Indicates if enough of the order is authorized to continue
     *
     * @return bool
     */
    public function isAuthorized(): bool
    {
        return $this->get('total_authorized') >= $this->get('total_due');
    }

    /**
     * When the order has been paid, but the order is still a draft, this will trigger the paid status change.
     */
    public function triggerPaidStatusChange()
    {
        if (!($this->isPaid() || $this->isAuthorized()) || $this->getState() !== self::STATE_CART) {
            $this->log('Triggered paid status change, but not authorized or paid, or not in cart state.', false);
            return;
        }

        if ($this->get('reference') === '') {
            $this->setReference();
            $this->save();
        }


        $statusChangeId = (int)$this->commerce->getOption('commerce.paid_status_change');
        $statusChange = $this->adapter->getObject('comStatusChange', [
            'id' => $statusChangeId,
            'source' => $this->get('status'),
        ]);
        if ($statusChange instanceof \comStatusChange) {
            $statusChange->processChange($this);
        } else {
            $this->log('triggerPaidStatusChange called, but status change ' . $statusChangeId . ' not available.', false);
        }
    }

    /**
     * Check if all items in the order are marked as completed (typically that means delivered)
     *
     * Required for moving an order from Processing to Complete state.
     *
     * @return bool
     */
    public function isComplete()
    {
        $complete = true;
        $items = $this->getItems();
        /** @var comOrderItem $item */
        foreach ($items as $item) {
            if (!$item->isComplete()) {
                $complete = false;
            }
        }

        return $complete;
    }

    /**
     * Returns what state the order is in, which can be used for determining what methods are available.
     * The method returns one of the comOrder::STATE_* constants.
     *
     * @return string
     */
    public function getState()
    {
        if ($this instanceof comCartOrder) {
            return self::STATE_CART;
        }
        if ($this instanceof comProcessingOrder) {
            return self::STATE_PROCESSING;
        }
        if ($this instanceof comCompletedOrder) {
            return self::STATE_COMPLETED;
        }
        if ($this instanceof comCancelledOrder) {
            return self::STATE_CANCELLED;
        }
        return self::STATE_UNKNOWN;
    }

    /**
     * Returns the current comStatus object describing where in the fulfillment process the order is currently.
     *
     * @return comStatus
     */
    public function getStatus()
    {
        if ($this->status && $this->status->get('id') === $this->get('status')) {
            return $this->status;
        }
        $status = $this->adapter->getObject('comStatus', $this->get('status'));
        if (!$status) {
            $status = $this->adapter->newObject('comStatus', array(
                'name' => 'Unknown status', // @todo i18n
                'color' => '#ff0000',
                'state' => comStatus::STATE_PROCESSING,
            ));
        }

        $this->status = $status;
        return $status;
    }

    /**
     * Returns an array of descending orders. Descendants are created primarily when marking a comCompletedOrder
     * as cancelled with comCompletedOrder::markCancelled, but can also be generated at other points through the
     * component.
     *
     * Descendant orders are orders that are directly related to the parent. E.g. a credit order to process a refund.
     *
     * @return array
     */
    public function getDescendantOrders()
    {
        return $this->getMany('Descendants');
    }

    /**
     * Gets the parent order, or false if there isn't a parent order.
     *
     * This is the opposite of comOrder::getDescendantOrders.
     *
     * @return bool|comOrder
     */
    public function getParentOrder()
    {
        $parent = $this->get('parent');
        if ($parent > 0 && $obj = $this->adapter->getObject('comOrder', $parent)) {
            return $obj;
        }
        return false;
    }

    /**
     * Given an idx value (or false), this makes sure it's unique in the cart.
     * Make sure $this->_items is filled prior to calling this method.
     *
     * @param int|bool $idx
     * @return int
     */
    public function getUniqueIdx($idx)
    {
        if (!$idx || $idx < 1) {
            // If there wasn't an idx passed, we set it to the number of items + 1 * 10.
            // This way, all items will get an idx of 10/20/30/40 etc, allowing inserting items in specific
            // places inside the cart (like adding a product-specific discount right after the product).
            $idx = (count($this->_items) + 1) * 10;
        }

        // We need to make sure the idx is unique. First grab all indexes in the currently added items
        $existingIdx = array();
        foreach ($this->_items as $existingItem) {
            /** @var comOrderItem $existingItem */
            $existingIdx[] = $existingItem->get('idx');
        }

        $highest = count($existingIdx) > 1 ? max($existingIdx) : reset($existingIdx);
        $idx = max($highest, $idx);

        // .. and then keep increasing the index until we have one that hasn't been used yet.
        while (in_array($idx, $existingIdx, true)) {
            $idx++;
        }
        return $idx;
    }

    public function getTaxTotals()
    {
        $results = [];

        $items = array_map(function ($item) {
            return $item->get('id');
        }, $this->getItems());

        if (empty($items)) {
            return $results;
        }

        $c = $this->adapter->newQuery(comOrderItemTax::class);
        $c->innerJoin(comOrderItem::class, 'OrderItem');
        $c->where([
            'OrderItem.id:IN' => $items,
        ]);
        $c->select([
            comOrderItemTax::class . '.*',
            'tax_group' => 'OrderItem.tax_group'
        ]);

        /** @var comOrderItemTax[] $collection */
        $collection = $this->adapter->getCollection(comOrderItemTax::class, $c);
        foreach ($collection as $itemTax) {
            $taxRateId = $itemTax->get('tax_rate');
            /** @var comTaxRate $taxRate */
            if (!isset($results[$taxRateId]) && $taxRate = $itemTax->getOne('TaxRate')) {
                $results[$taxRateId] = $taxRate->toArray();
                $results[$taxRateId]['total_taxed_amount'] = 0;
                $results[$taxRateId]['total_tax_amount'] = 0;
                $results[$taxRateId]['total'] = 0;
            }

            $results[$taxRateId]['is_inclusive'] = $itemTax->get('is_inclusive');
            $results[$taxRateId]['total_taxed_amount'] += $itemTax->get('taxed_amount');
            $results[$taxRateId]['total_tax_amount'] += $itemTax->get('tax_amount');

            if (!$itemTax->get('is_inclusive')) {
                $results[$taxRateId]['total'] += $itemTax->get('tax_amount') + $itemTax->get('taxed_amount');
            } else {
                $results[$taxRateId]['total'] += $itemTax->get('taxed_amount');
            }
        }

        $shipments = $this->getShipments();
        foreach ($shipments as $shipment) {
            $taxRateId = $shipment->get('tax_rate');

            // Don't include shipment in tax totals if there's no tax rate.
            if ($taxRateId < 1) {
                continue;
            }

            /** @var comTaxRate $taxRate */
            if (!array_key_exists($taxRateId, $results) && $taxRate = $this->adapter->getObject('comTaxRate', ['id' => $taxRateId])) {
                $results[$taxRateId] = $taxRate->toArray();
                $results[$taxRateId]['total_taxed_amount'] = 0;
                $results[$taxRateId]['total_tax_amount'] = 0;
                $results[$taxRateId]['total'] = 0;
            }

            $results[$taxRateId]['is_inclusive'] = $shipment->get('is_inclusive');
            $results[$taxRateId]['total_taxed_amount'] += $shipment->get('fee');
            $results[$taxRateId]['total_tax_amount'] += $shipment->get('tax_amount');

            $results[$taxRateId]['total'] += $shipment->get('fee_incl_tax');
        }

        foreach ($results as $key => $data) {
            $results[$key]['total_taxed_amount_formatted'] = $this->formatValue($results[$key]['total_taxed_amount'], 'financial');
            $results[$key]['total_tax_amount_formatted'] = $this->formatValue($results[$key]['total_tax_amount'], 'financial');
            $results[$key]['total_formatted'] = $this->formatValue($results[$key]['total'], 'financial');
        }

        return $results;
    }

    /**
     * @return false|comCoupon
     */
    public function hasCoupon()
    {
        $id = 0;
        $fld = $this->getOrderField('coupon');
        if ($fld instanceof \modmore\Commerce\Order\Field\Coupon) {
            $id = $fld->getId();
        }

        $coupon = $this->adapter->getObject('comCoupon', ['id' => $id, 'removed' => false]);
        if ($coupon instanceof comCoupon) {
            return $coupon;
        }
        return false;
    }

    /**
     * Creates an order log entry for the order.
     *
     * @param string $message Lexicon key for the log message.
     * @param bool $public
     * @param array $properties
     * @param int $createdOn Optionally the unix timestamp for when the order happened, defaults to right now
     * @param int $actionBy ID of the user that triggered this action (or under whose session it was triggered). Leave
     *      this at 0 to automatically detect the current user.
     * @return bool
     */
    public function log($message, $public = true, array $properties = array(), $createdOn = 0, $actionBy = 0)
    {
        if ($actionBy === 0) {
            $user = $this->adapter->getUser();
            $actionBy = ($user instanceof modUser || $user instanceof \MODX\Revolution\modUser) ? $user->get('id') : 0;
        }

        if ($this->get('id') < 1) {
            $logs = (array)$this->getProperty('logs', []);
            $logs[] = [
                'created_on' => time(),
                'action_by' => $actionBy,
                'public' => $public,
                'message' => $message,
                'properties' => $properties,
            ];
            $this->setProperty('logs', $logs);
            $this->save();
            return false;
        }

        $log = $this->adapter->newObject('comOrderLog');
        $log->fromArray([
            'order' => $this->get('id'),
            'created_on' => $createdOn > 0 ? $createdOn : time(),
            'action_by' => $actionBy,
            'public' => $public,
            'message' => $message
        ]);
        if (!empty($properties)) {
            $log->setProperties($properties);
        }
        return $log->save();
    }

    public function getStatusTag()
    {
        $status = $this->getStatus();
        $phs = $status->toArray();
        $phs['complimentary'] = $status->getComplimentaryColor();
        return $this->commerce->view()->render('admin/orders/status.twig', $phs);
    }

    public function setExpectedAddress(array $address, $merge = true)
    {
        if ($merge) {
            $previous = $this->getProperty('expected_address', []);
            $address = array_merge($previous, $address);
        }
        $this->setProperty('expected_address', $address);
    }

    /**
     * @return comOrderAddress|false
     */
    public function getExpectedAddress()
    {
        $info = $this->getProperty('expected_address');
        if (!is_array($info)) {
            $info = [];
        }
        /** @var comOrderAddress $address */
        $address = $this->adapter->newObject('comOrderAddress');
        $address->fromArray($info);
        return $address;
    }

    /**
     * Generates comOrderShipment records for the order, based on the delivery type of each product.
     *
     * This only generates shipments for while orders are in the CART state. For other states, it
     * instead calls $this->getShipments() which loads associated shipments from the database.
     *
     * @param bool $refresh
     * @return comOrderShipment[]
     */
    public function getGeneratedShipments($refresh = false)
    {
        if (($this->getState() !== self::STATE_CART) || $this->isManualOrder()) {
            return $this->getShipments();
        }
        if (!$refresh && count($this->_shipments) > 0) {
            return $this->_shipments;
        }
        $recalculateOrder = false;
        $originalShipments = $this->_shipments;
        $shipments = [];
        $shipmentIds = [];

        $items = $this->getItems();
        foreach ($items as $item) {
            $delTypeId = $item->get('delivery_type') ?: $this->commerce->getOption('commerce.default_delivery_type');

            $delType = $this->adapter->getObject('comDeliveryType', ['id' => $delTypeId]);
            $shipmentClass = $delType instanceof comDeliveryType ? $delType->get('shipment_type') : comOrderShipment::class;
            if (!class_exists($shipmentClass)) {
                $shipmentClass = comOrderShipment::class;
            }

            $shipment = null;

            // Check the shipments we already have for this delivery type
            if (array_key_exists($delTypeId, $shipments)) {
                $shipment = $shipments[$delTypeId];
            }

            // Try to re-use shipments previously created instead of regenerating them by the thousands on cart orders
            if (!$shipment && array_key_exists($delTypeId, $originalShipments)) {
                $shipment = $originalShipments[$delTypeId];

                // Remove from array cache - anything still left in there at the end will be removed
                unset($originalShipments[$delTypeId]);
            }

            // For persisted orders, try looking it up from the db
            if (!$shipment && $this->get('id') > 0) {
                $shipment = $this->adapter->getObject($shipmentClass, [
                    'order' => $this->get('id'),
                    'test' => $this->get('test'),
                    'delivery_type' => $delTypeId,
                ]);
            }

            // Create a new shipment if none found
            if (!$shipment) {
                /** @var comOrderShipment $shipment */
                $shipment = $this->adapter->newObject($shipmentClass);
                $shipment->setOrder($this);
                $shipment->set('test', $this->get('test'));
                $shipment->set('delivery_type', $delTypeId);
                $shipment->set('currency', $this->getCurrency()->get('alpha_code'));
            }

            // Update the shipment class if necessary
            $shipment->set('class_key', $shipmentClass);
            $shipment->save();

            // Save in a delivery type = shipment map
            $shipments[$delTypeId] = $shipment;

            // Save shipment IDs as well to easily delete invalid shipments
            $shipmentIds[] = $shipment->get('id');

            $item->set('shipment', $shipments[$delTypeId]->get('id'));
            $item->save();
        }

        // Refresh because we may have changed shipment info
        $this->getItems(false);

        // Re-calculate each shipment and assign shipping methods
        foreach ($shipments as $shipment) {
            $shipment->setOrder($this);
            $shipment->calculate();
            $currentMethod = $shipment->getShippingMethod();
            if (!$currentMethod || !$currentMethod->isAvailableForShipment($shipment)) {
                $methods = $shipment->getAvailableShippingMethods();
                if (count($methods) > 0) {
                    $shipment->setShippingMethod(reset($methods), []);
                    $shipment->save();
                    $recalculateOrder = true;
                }
            }
        }

        // Remove in-memory shipments that are invalid
        foreach ($originalShipments as $originalShipment) {
            $originalShipment->remove();
        }

        // If we have a persisted order, remove no longer needed shipments from the db
        if ($this->get('id') > 0) {
            $c = $this->adapter->newQuery('comOrderShipment');
            $c->where([
                'order' => $this->get('id'),
            ]);
            if (count($shipmentIds) > 0) {
                $c->where([
                    'id:NOT IN' => $shipmentIds
                ]);
            }
            foreach ($this->adapter->getIterator('comOrderShipment', $c) as $obsolete) {
                $obsolete->remove();
            }
        }

        $this->_shipments = $shipments;
        if ($recalculateOrder) {
            $this->calculate();
        }
        return $shipments;
    }

    /**
     * Gets the order shipments. For cart (concept) orders, this autogenerates them using $this->getGeneratedShipments
     *
     * @param bool $refresh
     * @return comOrderShipment[]
     */
    public function getShipments($refresh = false)
    {
        if (($this->getState() === self::STATE_CART) && !$this->isManualOrder()) {
            return $this->getGeneratedShipments($refresh);
        }
        if (!$refresh && count($this->_shipments) > 0) {
            return $this->_shipments;
        }

        // Get the order shipments from db
        $c = $this->adapter->newQuery('comOrderShipment');
        $c->where([
            'order' => $this->get('id'),
        ]);
        $shipments = $this->adapter->getCollection('comOrderShipment', $c);
        if (!is_array($shipments)) {
            $shipments = [];
        }
        $this->_shipments = $shipments;
        return $shipments;
    }

    /**
     * Gets the order invoices
     *
     * @param bool $refresh
     * @return \comInvoice[]
     */
    public function getInvoices($refresh = false)
    {
        if (!$refresh && count($this->_invoices) > 0) {
            return $this->_invoices;
        }

        $c = $this->adapter->newQuery('comInvoice');
        $c->where([
            'order' => $this->get('id')
        ]);
        $c->sortby('created_on', 'DESC');
        $invoices = $this->adapter->getCollection('comInvoice', $c);
        if (!is_array($invoices)) {
            $invoices = [];
        }
        $this->_invoices = $invoices;
        return $invoices;
    }

    /** Gets the order invoices
     * @param int $invoiceId
     * @return null|\comInvoice
     * @deprecated @todo Determine if we should keep this method before making it a supported api
     */

    public function getInvoice($invoiceId)
    {
        $c = $this->adapter->newQuery('comInvoice');
        $c->where([
            'order' => $this->get('id'),
            'id' => $invoiceId,
        ]);

        /** @var \comInvoice|null $invoice */
        $invoice = $this->adapter->getObject('comInvoice', $c);
        return $invoice;
    }

    /**
     * Returns, or creates, a random 64 byte string that represents this order. It's similar to an ID, but
     * impossible to enumerate.
     *
     * @return string
     * @throws Error
     */
    public function getSecret()
    {
        $secret = $this->get('secret');
        if (empty($secret)) {
            try {
                $secret = bin2hex(random_bytes(32));
            } catch (Error $e) {
                throw $e;
            } catch (Exception $e) {
                $this->adapter->log(modX::LOG_LEVEL_ERROR, 'Could not generate secure bytes for the order secret reference, got exception ' . get_class($e) . ' with message ' . $e->getMessage());
            }
            $this->set('secret', $secret);
        }
        return $secret;
    }

    /**
     * Returns (and generates if not set) the reference for the order.
     *
     * @return string
     */
    public function setReference()
    {
        $ref = $this->get('reference');
        if ($ref !== '') {
            return $ref;
        }

        $increment = $this->get('reference_incr');
        if ($increment === 0) {
            $increment = $this->getHighestReferenceIncrement();
            $increment++;
        }

        $phs = $this->toArray();
        $phs['increment'] = $increment;
        if ($phs['received_on'] === 0) {
            $phs['received_on'] = $phs['created_on'] > 0 ? $phs['created_on'] : time();
        }

        $templateString = $this->commerce->getOption('commerce.order_reference_template', null, '{{- increment|str_pad_left(5, \'0\') -}}');
        try {
            $reference = $this->commerce->view()->renderString($templateString, $phs);
        } catch (\modmore\Commerce\Exceptions\ViewException $e) {
            $this->adapter->log(1, 'Could not generate or render order_reference_template. ' . get_class($e) . ' with message: ' . $e->getMessage());
            return '';
        }

        $this->set('reference', $reference);
        $this->set('reference_incr', $increment);
        $this->save();

        return $reference;
    }

    private function getHighestReferenceIncrement()
    {
        $c = $this->adapter->newQuery('comOrder');
        $c->select($this->adapter->getSelectColumns('comOrder', 'comOrder', '', ['reference_incr']));
        $c->where([
            'test' => $this->get('test'),
            'AND:reference_incr:>' => 0,
            'AND:class_key:!=' => 'comCartOrder',
        ]);

        if ($this->commerce->getOption('commerce.order_increment_reset_yearly', null, false)) {
            $year = $this->get('received_on') > 0
                ? date('Y', $this->get('received_on'))
                : date('Y');
            $c->andCondition([
                'received_on:>=' => mktime(0, 0, 0, 1, 1, $year),
                'AND:received_on:<' => mktime(0, 0, 0, 1, 1, $year + 1)
            ]);
        }

        $c->sortby('reference_incr', 'DESC');
        $c->sortby('received_on', 'DESC');
        $c->sortby('created_on', 'DESC');
        $c->sortby('id', 'DESC');

        $c->limit(1);

        $start = (int)$this->adapter->getOption('commerce.order_increment_start', null, 1, true) - 1; //-1 to account for $increment++ in calling code

        $c->prepare();
        $query = $c->toSQL();
        $stmt = $this->adapter->query($query);
        if ($stmt && $increment = $stmt->fetchColumn()) {
            return max($increment, $start);
        }

        return $start;
    }

    /**
     * @param FieldInterface $field
     */
    public function setOrderField(FieldInterface $field)
    {
        $name = $field->getName();
        $obj = $this->adapter->getObject('comOrderField', [
            'order' => $this->get('id'),
            'name' => $name,
        ]);

        if (!$obj) {
            $obj = $this->adapter->newObject('comOrderField');
            $obj->set('order', $this->get('id'));
            $obj->set('name', $name);
        }
        $obj->set('type', get_class($field));
        $obj->set('value', $field->getStoredValue());
        $obj->save();
    }

    /**
     * @return FieldInterface[]
     */
    public function getOrderFields()
    {
        $fields = [];
        foreach ($this->adapter->getIterator('comOrderField', ['order' => $this->get('id')]) as $obj) {
            $type = class_exists($obj->get('type')) ? $obj->get('type') : \modmore\Commerce\Order\Field\Text::class;
            $name = $obj->get('name');
            $fields[$name] = new $type($this->commerce, $name, $obj->get('value'));
        }

        return $fields;
    }

    /**
     * @param $name
     * @return bool|\modmore\Commerce\Order\Field\FieldInterface
     */
    public function getOrderField($name)
    {
        $fields = $this->getOrderFields();
        if (array_key_exists($name, $fields)) {
            return $fields[$name];
        }
        return false;
    }

    /**
     * @param $name
     */
    public function removeOrderField($name)
    {
        $field = $this->adapter->getObject('comOrderField', [
            'order' => $this->get('id'),
            'name' => $name,
        ]);

        if ($field instanceof comOrderField) {
            $field->remove();
        }
    }

    /**
     * @return bool
     */
    public function isManualOrder(): bool
    {
        return $this->get('origin') === self::ORIGIN_MANUAL;
    }

    /**
     * @return bool
     */
    public function isCheckoutOrder(): bool
    {
        return $this->get('origin') === self::ORIGIN_CHECKOUT;
    }

    /**
     * @return bool
     */
    public function isSubscriptionOrder(): bool
    {
        return $this->get('origin') === self::ORIGIN_SUBSCRIPTION;
    }

    /**
     * Request an exclusive lock to process changes to this order. This is called internally
     * by the checkout and webhook processing, to ensure only the first request that comes
     * through will process an orders' payment status and such.
     *
     * After processing the order, you must also call {@see self::releaseProcessLock()} to
     * immediately release the lock. Failure to do so may keep an order locked longer than
     * needed, and cause issues with other processes trying to lock.
     *
     * If requesting a lock repeatedly, make sure to use sufficient delays between attempts
     * and RELOAD an in-memory order representation as it may have changed.
     *
     * Locks expire after 2,5 minutes.
     *
     * @return bool True if a lock was achieved, and you're ready to process, false if the
     * order is already locked by a different process.
     */
    final public function getProcessLock(): bool
    {
        // If the scheduler is not available, clear the locks table automatically
        // once every 1 in 10 requests just to ensure it doesn't clog up.
        if (random_int(0, 10) === 1 && !$this->commerce->scheduler()->isAvailable()) {
            \modmore\Commerce\Maintenance::releaseOrderLocks($this->commerce);
        }

        // We're using straight up SQL with a prepared PDO statement to avoid errors from
        // creeping into the MODX log. We want to handle it locally.
        $q = <<<MYSQL
INSERT
INTO {$this->xpdo->getTableName('comOrderLock')} (target, granted_on, expires_on)
VALUES (:target, :granted_on, :expires_on)
MYSQL;

        $insert = $this->xpdo->prepare($q);
        $insert->bindValue('target', $this->get('id'));
        $insert->bindValue('granted_on', time());
        $insert->bindValue('expires_on', time() + 150); // 2 minutes

        try {
            return $insert->execute() && $insert->errorCode() === '00000';
        } catch (PDOException $e) {
            return false;
        }
    }

    final public function releaseProcessLock(): void
    {
        $this->xpdo->removeCollection(comOrderLock::class, ['target' => $this->get('id')]);
    }
}
