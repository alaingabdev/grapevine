<?php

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
class comSessionCartOrder extends comCartOrder
{
    public const CONTENTS_SESSION_NAME = 'commerce_order_contents';
    public const ORDER_FIELDS = '_order_fields';

    protected static $currentOrder;

    /**
     * Overwritten from comOrder, the comSessionCartOrder provides a cart order implementation that does not
     * store any information in the database just yet; only in the session.
     *
     * @param Commerce $commerce
     * @return comCartOrder|comOrder
     */
    public static function loadUserOrder(\Commerce $commerce)
    {
        if (static::$currentOrder instanceof self) {
            return static::$currentOrder;
        }
        $orderDetails = false;

        if (isset($_SESSION[self::CONTENTS_SESSION_NAME]) && is_array($_SESSION[self::CONTENTS_SESSION_NAME])) {
            $orderDetails = $_SESSION[self::CONTENTS_SESSION_NAME];
        }

        $order = self::restoreUserOrder($commerce, $orderDetails);

        return $order;
    }

    /**
     * Creates a comSessionCart instance based on provided cart details (if any).
     *
     * @param Commerce $commerce
     * @param array|bool $orderDetails
     * @return comSessionCartOrder
     */
    public static function restoreUserOrder(Commerce $commerce, $orderDetails)
    {
        /** @var comSessionCartOrder|comOrder $order */
        $order = $commerce->adapter->newObject(__CLASS__);
        $order->set('origin', comOrder::ORIGIN_CHECKOUT);
        $order->set('currency', $commerce->currency->get('alpha_code'));
        $order->set('status', $commerce->getOption('commerce.draft_status'));
        if ($commerce->wctx instanceof modContext) {
            $order->set('context', $commerce->wctx->get('key'));
        }

        if (is_array($orderDetails)) {
            if (isset($orderDetails['object']) && is_array($orderDetails['object'])) {
                $order->fromArray($orderDetails['object'], '', true, true);
            }

            if (isset($orderDetails['shipments']) && is_array($orderDetails['shipments']) && count($orderDetails['shipments']) > 0) {
                $iterator = $commerce->adapter->getIterator(comOrderShipment::class, ['id:IN' => $orderDetails['shipments']]);
                $shipments = [];
                /** @var comOrderShipment $shipment */
                foreach ($iterator as $shipment) {
                    $shipment->setOrder($order);
                    $shipments[$shipment->get('delivery_type')] = $shipment;
                }
                $order->_setShipments($shipments);
            }

            if (isset($orderDetails['items']) && is_array($orderDetails['items'])) {
                foreach ($orderDetails['items'] as $itemArray) {
                    $item = null;
                    if (!empty($itemArray['id']) && $itemArray['id'] > 0) {
                        $item = $commerce->adapter->getObject(comOrderItem::class, [
                            'id' => $itemArray['id'],
                        ]);
                    }
                    if (!$item) {
                        /** @var comSessionCartOrderItem $item */
                        $item = $commerce->adapter->newObject(comSessionCartOrderItem::class);
                        $item->setOrder($order);
                        $item->fromArray($itemArray, '', true, true);
                    }
                    $order->addItem($item, $itemArray['idx'] ?? false, false);
                }
            }

            $order->getItems(true, true);
            $order->getShipments(true);

            if (isset($orderDetails['addresses']) && is_array($orderDetails['addresses'])) {
                foreach ($orderDetails['addresses'] as $type => $addressInfo) {
                    /** @var comOrderAddress $address */
                    $address = $commerce->adapter->newObject(comOrderAddress::class);
                    $address->fromArray($addressInfo, '', true, true);
                    $order->addAddress($address, $type);
                }
            }

            $order->calculate();
        }

        return $order;
    }

    /**
     * @param array $shipments
     * @internal ONLY for use by the restoreUserOrder to bypass regular shipment generation when rebuilding in memory
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    public function _setShipments(array $shipments): void
    {
        $this->_shipments = $shipments;
    }

    public function getItems($loadFromCache = true, $updateCache = true)
    {
        return $this->_items;
    }

    public function createPersistedCartOrder()
    {
        /** @var \comCartOrder $newOrder */
        $class = $this->adapter->getOption('commerce.classes.new_order', null, comCartOrder::class);
        /** @var comCartOrder $newOrder */
        $newOrder = $this->adapter->newObject($class);
        $newOrder->fromArray($this->toArray());
        $newOrder->set('class_key', $class);

        $items = $this->getItems();
        foreach ($items as $item) {
            /** @var \comOrderItem $newItem */
            $newItem = $this->adapter->getObject(comOrderItem::class, [
                'id' => $item->get('id')
            ]);

            if (!$newItem) {
                $newItem = $this->adapter->newObject(comOrderItem::class);
                $newItem->fromArray($item->toArray(), '', false, true);
                foreach ($item->getPriceAdjustments(comOrderItemAdjustment::class) as $adj) {
                    $newItem->addPriceAdjustment($adj, false);
                }
            }

            $newOrder->addItem($newItem, false, false);
        }

        if ($newOrder->save()) {
            foreach ($this->_shipments as $shipment) {
                $shipment->setOrder($newOrder);
                $shipment->save();
            }
            // Move over the addresses
            foreach ($this->getOrderAddresses() as $orderAddress) {
                $newOrder->addAddress($orderAddress, $orderAddress->get('type'));
            }

            $newOrder->calculate();
            $newOrder->persistOrderIdToSession();
            $newOrder->getItems(false);
            $newOrder->log('commerce.log.order_created', false);

            // Move the logs from the session-stored properties into the dedicated table
            $logs = $this->getProperty('logs', []);
            foreach ($logs as $log) {
                // action_by was introduced in 0.12.1; by checking if the key is set we prevent E_NOTICE on orders from before 0.12.1
                $actionBy = array_key_exists('action_by', $log) ? $log['action_by'] : 0;
                $newOrder->log($log['message'], $log['public'], $log['properties'], $log['created_on'], $actionBy);
            }
            $newOrder->unsetProperty('logs');

            // Move order fields from the session-stored properties into the dedicated table
            $fields = $this->getProperty(self::ORDER_FIELDS, []);
            foreach ($fields as $name => $field) {
                if (class_exists($field['type'])) {
                    $inst = new $field['type']($this->commerce, $name, $field['value']);
                    $newOrder->setOrderField($inst);
                }
            }
            $newOrder->unsetProperty(self::ORDER_FIELDS);
            $newOrder->save();

            // Make sure the old session is wiped, otherwise the customer will continue to see the same order
            // after completing this one.
            if (array_key_exists(self::CONTENTS_SESSION_NAME, $_SESSION)) {
                unset($_SESSION[self::CONTENTS_SESSION_NAME]);
            }
            if (array_key_exists(self::SESSION_NAME, $_SESSION)) {
                unset($_SESSION[self::SESSION_NAME]);
            }
            return $newOrder;
        }
        return $this;
    }


    /**
     * We don't actually want to, like, persist this one to the db. So don't. :D
     *
     * @param null $cacheFlag
     * @return bool
     */
    public function save($cacheFlag = null)
    {
        $_SESSION[self::CONTENTS_SESSION_NAME] = $this->prepareForSessionStorage();
        return true;
    }

    /**
     * Loops over the items to get it ready in the way we want it for storing in the session.
     *
     * @return array
     */
    public function prepareForSessionStorage()
    {
        $cartItems = [];
        foreach ($this->getItems() as $item) {
            $cartItems[] = $item->toArray('', true);
        }

        $shipmentIds = [];
        foreach ($this->_shipments as $shipment) {
            $shipmentIds[] = $shipment->get('id');
        }

        $addresses = [];
        foreach ($this->_addresses as $type => $address) {
            $addresses[$type] = $address->toArray();
        }
        return [
            'object' => $this->toArray('', true),
            'items' => $cartItems,
            'shipments' => $shipmentIds,
            'addresses' => $addresses,
        ];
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

        // Remove it from the internal items collection
        $pos = array_search($item, $this->_items, true);
        if ($pos !== false) {
            unset($this->_items[$pos]);
        }

        $this->calculate();
    }

    public function setOrderField(FieldInterface $field)
    {
        $fields = (array)$this->getProperty(self::ORDER_FIELDS, []);
        $fields[$field->getName()] = [
            'type' => get_class($field),
            'value' => $field->getStoredValue()
        ];
        $this->setProperty(self::ORDER_FIELDS, $fields);
        $this->save();
    }

    public function getOrderFields()
    {
        $fields = (array)$this->getProperty(self::ORDER_FIELDS, []);
        $return = [];

        foreach ($fields as $name => $field) {
            if (class_exists($field['type'])) {
                $return[$name] = new $field['type']($this->commerce, $name, $field['value']);
            }
        }
        return $return;
    }

    public function removeOrderField($name)
    {
        $fields = (array)$this->getProperty(self::ORDER_FIELDS, []);
        if (array_key_exists($name, $fields)) {
            unset($fields[$name]);
        }
        $this->setProperty(self::ORDER_FIELDS, $fields);
        $this->save();
    }

    public function addAddress($address, $type = 'billing')
    {
        if ($address instanceof comAddress) {
            $address = $this->createOrderAddressFromUserAddress($address, $type);
        }

        $address->set('type', $type);
        $this->_addresses[$type] = $address;

        // Fire the ADDRESS_ADDED event that triggers when an address is added to the order.
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_ADDRESS_ADDED, new \modmore\Commerce\Events\Address($address));
        // Also re-calculate the order; a change in address could affect pricing/taxes
        $this->calculate(true);
    }

    public function getOrderAddresses($cached = true)
    {
        return $this->_addresses;
    }
}
