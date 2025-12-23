<?php

use modmore\Commerce\Events\MessagePlaceholders;
use modmore\Commerce\Exceptions\ViewException;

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
class comOrderMessage extends comSimpleObject
{
    public function save($cacheFlag = null)
    {
        if ($this->isNew()) {
            $this->set('created_on', time());
            $user = $this->adapter->getUser();
            if ($user instanceof modUser || $user instanceof \MODX\Revolution\modUser) {
                $this->set('created_by', $user->get('id'));
            }
        }

        return parent::save($cacheFlag);
    }

    /**
     * @param Commerce $commerce
     * @param array $data
     * @return bool
     * @throws Exception if the message object can't be found or was already sent
     */
    public static function sendAsync(Commerce $commerce, array $data): bool
    {
        $obj = $commerce->adapter->getObject(comOrderMessage::class, [
            'id' => (int)$data['id'],
            'sent' => false,
        ]);
        if ($obj && $obj instanceof comOrderMessage) {
            if ($obj->send()) {
                return true;
            }
            throw new Exception('Failed to send message, more information may be found in the MODX error log.');
        }
        throw new Exception('Object with ID ' . $data['id'] . ' not found, or already sent.');
    }


    public function send()
    {
        $this->set('sent', true);
        $this->set('sent_on', time());
        if ($user = $this->adapter->getUser()) {
            $this->set('sent_by', $user->get('id'));
        }

        $order =& $this->getOne('Order');
        if ($order instanceof comOrder) {
            $order->log('commerce.log.message_sent', false, [
                'type' => $this->adapter->lexicon('commerce.' . $this->get('class_key')),
                'recipient' => $this->get('recipient'),
            ]);
        }

        return $this->save();
    }

    /**
     * Renders the message for display in the dashboard.
     *
     * @return string
     */
    public function getMessageContent()
    {
        return $this->get('content');
    }

    final public function getPlaceholders(): array
    {
        $order = $this->adapter->getObject('comOrder', $this->get('order'));
        if (!($order instanceof comOrder)) {
            $this->adapter->log(1, '[Commerce.comOrderEmailMessage] Could not send email: unable to load order with ID ' . $this->get('order'));
            return [];
        }

        $values = [];
        $values['order'] = $order->toArray();
        $values['taxes'] = $order->getTaxTotals();

        // Load order fields, as rendered for customers
        $values['order_fields'] = [];
        $fields = $order->getOrderFields();
        foreach ($fields as $fld) {
            $rendered = $fld->renderForCustomer();
            if (!empty($rendered)) {
                $values['order_fields'][$fld->getName()] = $rendered;
            }
        }

        $items = [];
        $itemsCollection = $order->getItems();
        foreach ($itemsCollection as $item) {
            $ta = $item->toArray();
            $ta['adjustments'] = [];
            if ($product = $item->getProduct()) {
                $ta['product'] = $product->toArray();
            }
            foreach ($item->getPriceAdjustments(comOrderItemAdjustment::class) as $adj) {
                $ta['adjustments'][] = $adj->toArray();
            }
            $items[] = $ta;
        }
        $values['items'] = $items;

        if ($billingAddress = $order->getBillingAddress()) {
            $values['billing_address'] = $billingAddress->toArray();
        }

        if ($shippingAddress = $order->getShippingAddress()) {
            $values['shipping_address'] = $shippingAddress->toArray();
        }

        if ($shippingMethod = $order->getShippingMethod()) {
            $values['shipping_method'] = $shippingMethod->toArray();
        }

        $values['shipments'] = [];
        $values['shipping_method_note'] = [];
        $shipments = $order->getShipments();
        foreach ($shipments as $shipment) {
            $ta = $shipment->toArray();
            if ($method = $shipment->getShippingMethod()) {
                $ta['method'] = $method->toArray();

                $emailNote = $method->getEmailNote();
                if (!empty($emailNote)) {
                    try {
                        $context = array_merge($values, ['shipment' => $ta]);
                        $emailNote = $this->commerce->view()->renderString($emailNote, $context);
                        $ta['email_note'] = $emailNote;
                        $values['shipping_method_note'][] = $emailNote;
                    } catch (ViewException $e) {
                        $this->adapter->log(
                            1,
                            'Exception ' . get_class($e) . ' for Twig template from email_note on shipping method ' . $method->get('id') . ' / ' . $method->get('name') . ': ' . $e->getMessage()
                        );
                    }
                }
            }
            $values['shipments'][] = $ta;
        }
        $values['shipping_method_note'] = implode('', $values['shipping_method_note']);

        $values['transactions'] = [];
        $values['payment_method_note'] = [];
        $transactions = $order->getTransactions();
        foreach ($transactions as $transaction) {
            if ($transaction->get('status') === comTransaction::STATUS_COMPLETED) {
                $ta = $transaction->toArray();
                if ($method = $transaction->getMethod()) {
                    $ta['method'] = $method->toArray();

                    $emailNote = $method->getEmailNote();
                    if (!empty($emailNote)) {
                        try {
                            $context = array_merge($values, ['transaction' => $ta]);
                            $emailNote = $this->commerce->view()->renderString($emailNote, $context);
                            $ta['email_note'] = $emailNote;
                            $values['payment_method_note'][] = $emailNote;
                        } catch (ViewException $e) {
                            $this->adapter->log(1, 'Exception ' . get_class($e) . ' for Twig template from email_note on payment method ' . $method->get('id') . ' / ' . $method->get('name') . ': ' . $e->getMessage());
                        }
                    }
                }
                $values['transactions'][] = $ta;
            }
        }
        $values['payment_method_note'] = implode('', $values['payment_method_note']);

        $settings = ['site_url', 'site_name'];

        // TODO: For now as a placeholder this is just building a link to the payment step in the regular checkout.
        // TODO: Once payment states are done, this will need to be something else as the checkout order is based on the user session, not the link!
        $checkoutId = $this->commerce->getOption('commerce.checkout_resource');

        $values['config'] = [
            'site_url' => $this->commerce->getOption('site_url'),
            'site_name' => $this->commerce->getOption('site_name'),
            'email_header' => $this->commerce->getOption('commerce.email_header_url'),
            'email_footer' => $this->commerce->getOption('commerce.email_footer_text'),
            'payment_url' => $checkoutId ? $this->adapter->makeResourceUrl(
                $checkoutId,
                '',
                ['step' => 'payment'],
                'full'
            ) : ''
        ];
        foreach ($settings as $key) {
            $values['config'][$key] = $this->commerce->getOption($key);
        }

        /**
         * Fire the \Commerce::EVENT_ORDER_MESSAGE_PLACEHOLDERS event to get additional placeholders
         *
         * @var MessagePlaceholders $event
         */
        $event = $this->commerce->dispatcher->dispatch(Commerce::EVENT_ORDER_MESSAGE_PLACEHOLDERS, new MessagePlaceholders($this, $order));
        $phs = $event->getPlaceholders();
        $values = array_merge($values, $phs);
        return $values;
    }
}
