<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Orders extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.orders');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.orders.description');
    }

    public function getGroup()
    {
        return 'orders';
    }

    public function getOptions()
    {
        $fields = [];

        $options = [['value' => '', 'label' => $this->adapter->lexicon('commerce.order')]];
        $descendants = $this->adapter->getDescendants('comOrder');
        foreach ($descendants as $desc) {
            switch ($desc) {
                case 'comCartOrder':
                    $label = $this->adapter->lexicon('commerce.state_draft');
                    break;
                case 'comSessionCartOrder':
                    // This isn't in the db, so don't show it
                    continue 2;
                    break;
                case 'comProcessingOrder':
                    $label = $this->adapter->lexicon('commerce.state_processing');
                    break;
                case 'comCompletedOrder':
                    $label = $this->adapter->lexicon('commerce.state_completed');
                    break;
                case 'comCancelledOrder':
                    $label = $this->adapter->lexicon('commerce.state_cancelled');
                    break;
                case 'comRefundedOrder':
                    $label = $this->adapter->lexicon('commerce.state_refunded');
                    break;
                default:
                    $label = $desc;
                    break;
            }
            $options[] = ['value' => $desc, 'label' => $label];
        }
        $fields[] = new SelectField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'options' => $options,
        ]);
        $fields[] = new SelectField($this->commerce, [
            'name' => 'status',
            'label' => $this->adapter->lexicon('commerce.status'),
            'emptyOption' => true,
            'optionsClass' => 'comStatus',
            'optionsCondition' => ['removed' => false],
        ]);

        $fields[] = new DateField($this->commerce, [
            'name' => 'period_from',
            'label' => $this->adapter->lexicon('commerce.report.period_from'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'name' => 'period_until',
            'label' => $this->adapter->lexicon('commerce.report.period_until'),
        ]);
        $fields[] = new SelectField($this->commerce, [
            'name' => 'context',
            'label' => $this->adapter->lexicon('commerce.report.context'),
            'optionsClass' => 'modContext',
            'emptyOption' => true
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'include_items',
            'label' => $this->adapter->lexicon('commerce.report.include_items'),
        ]);

        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('reference', $this->adapter->lexicon('commerce.reference'), true);
        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('reference_incr', $this->adapter->lexicon('commerce.reference_incr'), true);
        $headers[] = new Header('test', $this->adapter->lexicon('commerce.mode.test'), true);
        $headers[] = new Header('received_on', $this->adapter->lexicon('commerce.received_on'), true);
        $headers[] = new Header('status', $this->adapter->lexicon('commerce.status'), true);
        $headers[] = new Header('user', $this->adapter->lexicon('commerce.user'), true);
        $headers[] = new Header('context', $this->adapter->lexicon('commerce.context'), true);
        $headers[] = new Header('class_key', $this->adapter->lexicon('commerce.class_key'), true);

        $headers[] = new Header('total_quantity', $this->adapter->lexicon('commerce.total_quantity'), true);
        $headers[] = new Header('currency', $this->adapter->lexicon('commerce.currency'), true);
        $headers[] = new Header('subtotal', $this->adapter->lexicon('commerce.subtotal'), true);
        $headers[] = new Header('discount', $this->adapter->lexicon('commerce.discount'), true);
        $headers[] = new Header('shipping', $this->adapter->lexicon('commerce.shipping'), true);
        $headers[] = new Header('transaction', $this->adapter->lexicon('commerce.transaction'), true);
        $headers[] = new Header('total_before_tax', $this->adapter->lexicon('commerce.total_before_tax'), true);
        $headers[] = new Header('total_ex_tax', $this->adapter->lexicon('commerce.total_ex_tax'), true);
        $headers[] = new Header('tax', $this->adapter->lexicon('commerce.tax'), true);
        $headers[] = new Header('total', $this->adapter->lexicon('commerce.total'), true);
        $headers[] = new Header('total_due', $this->adapter->lexicon('commerce.total_due'), true);

        $headers[] = new Header('created_on', $this->adapter->lexicon('commerce.created_on'), true);
        $headers[] = new Header('last_updated_on', $this->adapter->lexicon('commerce.last_updated_on'), true);
        $headers[] = new Header('status_updated_on', $this->adapter->lexicon('commerce.status_updated_on'), true);
        $headers[] = new Header('created_by', $this->adapter->lexicon('commerce.created_by'), true);
        $headers[] = new Header('last_updated_by', $this->adapter->lexicon('commerce.last_updated_by'), true);
        $headers[] = new Header('status_updated_by', $this->adapter->lexicon('commerce.status_updated_by'), true);

        $headers[] = new Header('item_id', $this->adapter->lexicon('commerce.item'), true);
        $headers[] = new Header('item_product', $this->adapter->lexicon('commerce.product'), true);
        $headers[] = new Header('item_sku', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.sku'), true);
        $headers[] = new Header('item_name', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.name'), true);
        $headers[] = new Header('item_price', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.price'), true);
        $headers[] = new Header('item_quantity', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.quantity'), true);
        $headers[] = new Header('item_subtotal', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.subtotal'), true);
        $headers[] = new Header('item_discount', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.discount'), true);
        $headers[] = new Header('item_total_before_tax', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.total_before_tax'), true);
        $headers[] = new Header('item_total_ex_tax', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.total_ex_tax'), true);
        $headers[] = new Header('item_tax', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.tax'), true);
        $headers[] = new Header('item_total', $this->adapter->lexicon('commerce.item') . ' ' . $this->adapter->lexicon('commerce.total'), true);

        $headers[] = new Header('billing_address_firstname', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.firstname'));
        $headers[] = new Header('billing_address_lastname', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.lastname'));
        $headers[] = new Header('billing_address_fullname', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.name'));
        $headers[] = new Header('billing_address_address1', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.address'));
        $headers[] = new Header('billing_address_address2', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.address2'));
        $headers[] = new Header('billing_address_zip', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.zip'));
        $headers[] = new Header('billing_address_city', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.city'));
        $headers[] = new Header('billing_address_state', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.state'));
        $headers[] = new Header('billing_address_country', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.country'));
        $headers[] = new Header('billing_address_phone', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.phone'));
        $headers[] = new Header('billing_address_mobile', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.mobile'));
        $headers[] = new Header('billing_address_email', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.email'));

        $headers[] = new Header('shipping_address_firstname', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.firstname'));
        $headers[] = new Header('shipping_address_lastname', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.lastname'));
        $headers[] = new Header('shipping_address_fullname', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.name'));
        $headers[] = new Header('shipping_address_address1', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.address'));
        $headers[] = new Header('shipping_address_address2', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.address2'));
        $headers[] = new Header('shipping_address_zip', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.zip'));
        $headers[] = new Header('shipping_address_city', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.city'));
        $headers[] = new Header('shipping_address_state', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.state'));
        $headers[] = new Header('shipping_address_country', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.country'));
        $headers[] = new Header('shipping_address_phone', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.phone'));
        $headers[] = new Header('shipping_address_mobile', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.mobile'));
        $headers[] = new Header('shipping_address_email', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.email'));

//        $headers[] = new Header('shipping_method', $this->adapter->lexicon('commerce.shipping_method'), true);
        $headers[] = new Header('parent', $this->adapter->lexicon('commerce.parent'), true);
        $headers[] = new Header('guest_checkout', $this->adapter->lexicon('commerce.guest_checkout'), false);
        $headers[] = new Header('properties', $this->adapter->lexicon('commerce.properties'), false);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comOrder');
        $c->where([
            'test' => $this->commerce->isTestMode(),
        ]);
        if ($classKey = $this->getOption('class_key')) {
            $c->where([
                'class_key' => $classKey
            ]);
        }
        if ($context = $this->getOption('context')) {
            $c->where([
                'context' => $context
            ]);
        }
        if ($status = $this->getOption('status')) {
            $c->where([
                'status' => $status,
            ]);
        }

        $c->leftJoin('comStatus', 'Status');
        $c->leftJoin('comOrderAddress', 'BillingAddress', 'comOrder.id = BillingAddress.order AND BillingAddress.type = \'billing\'');
        $c->leftJoin('comOrderAddress', 'ShippingAddress', 'comOrder.id = ShippingAddress.order AND ShippingAddress.type = \'shipping\'');
        $c->leftJoin('modUser', 'User');
        $c->leftJoin('modUser', 'CreatedBy');
        $c->leftJoin('modUser', 'LastUpdatedBy');
        $c->leftJoin('modUser', 'StatusUpdatedBy');
        $c->select($this->adapter->getSelectColumns('comOrder', 'comOrder'));
        $c->select($this->adapter->getSelectColumns('comStatus', 'Status', 'status_', ['id', 'name']));
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'BillingAddress', 'billing_address_'));
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'ShippingAddress', 'shipping_address_'));
        $c->select($this->adapter->getSelectColumns('modUser', 'User', 'user_', ['id', 'username']));
        $c->select($this->adapter->getSelectColumns('modUser', 'CreatedBy', 'created_by_', ['id', 'username']));
        $c->select($this->adapter->getSelectColumns('modUser', 'LastUpdatedBy', 'last_updated_by_', ['id', 'username']));
        $c->select($this->adapter->getSelectColumns('modUser', 'StatusUpdatedBy', 'status_updated_by_', ['id', 'username']));

        $this->applyFromUntilFilter($c, 'comOrder.created_on');

        /** @var \comOrder $order */
        foreach ($this->adapter->getIterator('comOrder', $c) as $order) {
            $data = $order->toArray();

            // Format the various dates
            $data['created_on'] = date(DATE_ATOM, $data['created_on']);
            $data['received_on'] = $data['received_on'] > 0 ? date(DATE_ATOM, $data['received_on']) : '';
            $data['last_updated_on'] = $data['last_updated_on'] > 0 ? date(DATE_ATOM, $data['last_updated_on']) : '';
            $data['status_updated_on'] = $data['status_updated_on'] > 0 ? date(DATE_ATOM, $data['status_updated_on']) : '';

            // Special handling for some properties we want to show as dedicated columns
            $data['guest_checkout'] = $order->getProperty('guest_checkout', false) ? 1 : 0;
            $order->unsetProperty('guest_checkout');
            $data['properties'] = $order->getProperties();

            // Show the status name instead of the ID if available
            $data['status'] = $data['status_name'] ?: $data['status'];

            // for optional user-related fields, only add a value if we have a username or an unresolved user id
            $userFields = ['user', 'created_by', 'last_updated_by', 'status_updated_by'];
            foreach ($userFields as $fld) {
                $usernameFld = $fld . '_username';
                if (isset($data[$usernameFld]) && $data[$usernameFld] !== '') {
                    $data[$fld] = $data[$usernameFld];
                } else {
                    $data[$fld] = $data[$fld] > 0 ? $data[$fld] : '';
                }
            }

            if ($this->getOption('include_items')) {
                $items = $order->getItems();
                $first = true;
                foreach ($items as $item) {
                    $dataWithItem = $first
                        ? array_merge($data, $item->toArray('item_'))
                        : array_merge([
                            'reference' => $data['reference'],
                            'id' => $data['id'],
                        ], $item->toArray('item_'));

                    $first = false;
                    $rows[] = new Row($dataWithItem);
                }
            } else {
                $rows[] = new Row($data);
            }
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        return [];
    }
}
