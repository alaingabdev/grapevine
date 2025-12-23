<?php

use GuzzleHttp\Client;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;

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
class comStatusChangeActionWebhook extends comStatusChangeAction
{
    public function process(comOrder $order, comStatus $oldStatus, comStatus $newStatus, comStatusChange $statusChange)
    {

        $method = $this->getProperty('method', 'POST');
        $url = $this->getProperty('url');

        if (empty($url) || !in_array($method, ['GET', 'POST'], true)) {
            return false;
        }

        $headers = [
            'User-Agent' => 'Commerce Webhook (v' . (string)$this->commerce->version . ')',
        ];
        $requestBody = '';

        if ($this->getProperty('include_order')) {
            $headers['Content-Type'] = 'application/json';
            $requestBody = $this->getRequestBody($order, $newStatus);
        }

        $client = new Client();
        $response = $client->request($method, $url, [
            \GuzzleHttp\RequestOptions::BODY => $requestBody,
            \GuzzleHttp\RequestOptions::HTTP_ERRORS => false,
            \GuzzleHttp\RequestOptions::CONNECT_TIMEOUT => 5,
            \GuzzleHttp\RequestOptions::TIMEOUT => 10,
            \GuzzleHttp\RequestOptions::HEADERS => $headers,
        ]);

        $statusCode = $response->getStatusCode();

        $resBody = (string)$response->getBody();

        if ($statusCode !== 200) {
            $this->adapter->log(modX::LOG_LEVEL_ERROR, "[Webhook Status Change {$this->get('id')}] Received unexpected status code {$statusCode} sending {$method} webhook to {$url}  -- Response: {$resBody}");
            return false;
        }

        if ($this->getProperty('log_response')) {
            $this->adapter->log(modX::LOG_LEVEL_ERROR, "[Webhook Status Change {$this->get('id')}] {$method} webhook to {$url} response: {$resBody}");
        }

        return true;
    }


    public function getModelFields(): array
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[url]',
            'label' => $this->adapter->lexicon('commerce.webhook.url'),
            'value' => $this->getProperty('url')
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'properties[method]',
            'label' => $this->adapter->lexicon('commerce.webhook.method'),
            'value' => $this->getProperty('method'),
            'options' => [
                [
                    'label' => 'GET',
                    'value' => 'GET',
                ],
                [
                    'label' => 'POST',
                    'value' => 'POST',
                ],
            ]
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[include_order]',
            'label' => $this->adapter->lexicon('commerce.webhook.include_order'),
            'description' => $this->adapter->lexicon('commerce.webhook.include_order_desc'),
            'value' => $this->getProperty('include_order')
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[include_order_items]',
            'label' => $this->adapter->lexicon('commerce.webhook.include_order_items'),
            'description' => $this->adapter->lexicon('commerce.webhook.include_order_items_desc'),
            'value' => $this->getProperty('include_order_items')
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[include_addresses]',
            'label' => $this->adapter->lexicon('commerce.webhook.include_addresses'),
            'description' => $this->adapter->lexicon('commerce.webhook.include_addresses_desc'),
            'value' => $this->getProperty('include_addresses')
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[include_transactions]',
            'label' => $this->adapter->lexicon('commerce.webhook.include_transactions'),
            'description' => $this->adapter->lexicon('commerce.webhook.include_transactions_desc'),
            'value' => $this->getProperty('include_transactions')
        ]);
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[include_shipments]',
            'label' => $this->adapter->lexicon('commerce.webhook.include_shipments'),
            'description' => $this->adapter->lexicon('commerce.webhook.include_shipments_desc'),
            'value' => $this->getProperty('include_shipments')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[log_response]',
            'label' => $this->adapter->lexicon('commerce.webhook.log_response'),
            'description' => $this->adapter->lexicon('commerce.webhook.log_response_desc'),
            'value' => $this->getProperty('log_response')
        ]);

        $fields[] = new SelectField($this->commerce, [
            'name' => 'properties[test_order]',
            'label' => $this->adapter->lexicon('commerce.webhook.test_order'),
            'description' => $this->adapter->lexicon('commerce.webhook.test_order_desc'),
            'value' => '',
            'options' => $this->getTestOrders(),
        ]);

        if ($this->getProperty('test_order')) {
            $order = $this->adapter->getObject(comOrder::class, [
                'test' => $this->commerce->isTestMode(),
                'id' => $this->getProperty('test_order'),
            ]);
            if ($order) {
                $statusChangeId = (int)$this->commerce->getOption('commerce.paid_status_change');
                $statusChange = $this->adapter->getObject('comStatusChange', [
                    'id' => $statusChangeId,
                ]);
                if ($statusChange) {
                    $this->process($order, $order->getStatus(), $order->getStatus(), $statusChange);
                }
            }
            $this->unsetProperty('test_order');
        }


        return $fields;
    }

    private function getRequestBody(comOrder $order, comStatus $status)
    {
        $data = $order->get([
            'id',
            'payment_status',
            'origin',
            'currency',
            'context',
            'reference',

            'subtotal', 'subtotal_formatted',
            'discount', 'discount_formatted',
            'shipping', 'shipping_formatted',
            'transaction', 'transaction_formatted',
            'total_before_tax', 'total_before_tax_formatted',
            'total_ex_tax', 'total_ex_tax_formatted',
            'tax', 'tax_formatted',
            'total', 'total_formatted',
            'total_authorized', 'total_authorized_formatted',
            'total_paid', 'total_paid_formatted',
            'total_refunded', 'total_refunded_formatted',
            'total_due', 'total_due_formatted',
            'total_quantity',

            'received_on', 'received_on_formatted',
        ]);

        $data['user'] = ($user = $order->getOne('User')) ? $user->get('username') : '';

        $data['status'] = [
            'id' => $status->get('id'),
            'name' => $status->get('name'),
        ];

        if ($this->getProperty('include_order_items', false)) {
            $data['items'] = [];
            $items = $order->getItems();
            foreach ($items as $item) {
                $ia = $item->get([
                    'id',
                    'shipment',
                    'sku',
                    'name', 'name_primary',
                    'description', 'description_primary',
                    'link',
                    'price', 'price_formatted',
                    'regular_price', 'regular_price_formatted',
                    'image',
                    'quantity', 'quantity_formatted',
                    'subtotal', 'subtotal_formatted',
                    'discount', 'discount_formatted',
                    'total_before_tax', 'total_before_tax_formatted',
                    'total_ex_tax', 'total_ex_tax_formatted',
                    'tax', 'tax_formatted',
                    'total', 'total_formatted',
                    'comment',
                ]);

                $ia['tax_details'] = $item->getAppliedItemTaxRows();
                $ia['tax_details'] = array_values($ia['tax_details']); // remove array
                $ia['tax_details'] = array_map(static function (comOrderItemTax $taxRow) {
                    return $taxRow->toArray();
                }, $ia['tax_details']);

                if ($product = $item->getProduct()) {
                    $ia['product'] = $product->get([
                        'id', 'sku', 'name', 'barcode', 'stock', 'stock_infinite',
                    ]);
                }

                $data['items'][] = $ia;
            }
        }

        if ($this->getProperty('include_addresses')) {
            $data['addresses'] = [
                'shipping' => ($shipping = $order->getShippingAddress()) ? $shipping->toArray() : [],
                'billing' => ($billing = $order->getBillingAddress()) ? $billing->toArray() : [],
            ];
        }

        if ($this->getProperty('include_transactions')) {
            $transactions = $order->getTransactions();
            $data['transactions'] = [];
            foreach ($transactions as $transaction) {
                if ($transaction->isAuthorized() || $transaction->isCompleted()) {
                    $ta = $transaction->get([
                        'id',
                        'status',
                        'reference',
                        'currency',
                        'amount',
                        'amount_authorized',
                        'amount_charged',
                        'fee',
                    ]);
                    $ta['method'] = ($method = $transaction->getMethod())
                        ? $method->get(['id', 'name'])
                        : $transaction->get('method');

                    $data['transactions'][] = $ta;
                }
            }
        }

        if ($this->getProperty('include_shipments')) {
            $data['shipments'] = [];
            foreach ($order->getShipments() as $shipment) {
                $sa = $shipment->get([
                    'id',
                    'tracking_reference',
                    'fee', 'fee_formatted',
                    'tax_rate',
                    'tax_percentage',
                    'fee_ex_tax', 'fee_ex_tax_formatted',
                    'tax_amount', 'tax_amount_formatted',
                    'fee_incl_tax', 'fee_incl_tax_formatted',
                ]);
                $sa['method'] = ($method = $shipment->getShippingMethod())
                    ? $method->get(['id', 'name'])
                    : $shipment->get('method');

                $data['shipments'][] = $sa;
            }
        }

        return json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function getTestOrders(): array
    {
        $c = $this->adapter->newQuery(comOrder::class);
        $c->where([
            'test' => $this->commerce->isTestMode(),
            'AND:received_on:>' => 0,
            'AND:total:>' => 0,
        ]);
        $c->select($this->adapter->getSelectColumns(comOrder::class, 'comOrder', '', ['id', 'reference', 'received_on']));
        $c->limit(10);
        $c->sortby('received_on', 'DESC');

        $opts = [
            [
                'value' => '',
                'label' => '',
            ]
        ];
        /** @var comOrder $order */
        foreach ($this->adapter->getIterator(comOrder::class, $c) as $order) {
            $opts[] = [
                'value' => $order->get('id'),
                'label' => $order->get('reference') . ' - ' . $order->get('received_on_formatted'),
            ];
        }

        return $opts;
    }
}
