<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\ProductField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class ProductCustomers extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.productcustomers');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.productcustomers.description');
    }

    public function getGroup()
    {
        return 'products';
    }

    public function getOptions()
    {
        $fields = [];

        $options = [['value' => '', 'label' => $this->adapter->lexicon('commerce.comProduct')]];
        $descendants = $this->adapter->getDescendants('comProduct');
        foreach ($descendants as $desc) {
            $options[] = ['value' => $desc, 'label' => $this->adapter->lexicon('commerce.' . $desc)];
        }
        $fields[] = new SelectField($this->commerce, [
            'name' => 'class_key',
            'label' => $this->adapter->lexicon('commerce.class_key'),
            'options' => $options,
        ]);
        $fields[] = new ProductField($this->commerce, [
            'name' => 'product',
            'label' => $this->adapter->lexicon('commerce.product'),
        ]);

        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('product_id', $this->adapter->lexicon('commerce.product'), true);
        $headers[] = new Header('product_sku', $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.sku'), true);
        $headers[] = new Header('product_name', $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.name'), true);
//        $headers[] = new Header('description',  $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.description'), true);
        $headers[] = new Header('product_price', $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.price'), true);
//        $headers[] = new Header('stock', $this->adapter->lexicon('commerce.stock'), true);
//        $headers[] = new Header('weight', $this->adapter->lexicon('commerce.weight'), true);
//        $headers[] = new Header('weight_unit', $this->adapter->lexicon('commerce.weight_unit'), true);
        $headers[] = new Header('product_class_key', $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.class_key'), true);
//        $headers[] = new Header('target', $this->adapter->lexicon('commerce.target'), true);
//        $headers[] = new Header('product_properties', $this->adapter->lexicon('commerce.product') . ' ' . $this->adapter->lexicon('commerce.properties'), false);
        $headers[] = new Header('quantity', $this->adapter->lexicon('commerce.quantity'));

        $headers[] = new Header('order_reference', $this->adapter->lexicon('commerce.order') . ' ' . $this->adapter->lexicon('commerce.reference'));
        $headers[] = new Header('order_id', $this->adapter->lexicon('commerce.order') . ' ' . $this->adapter->lexicon('commerce.id'));
        $headers[] = new Header('order_received_on', $this->adapter->lexicon('commerce.order') . ' ' . $this->adapter->lexicon('commerce.received_on'));
        $headers[] = new Header('order_created_on', $this->adapter->lexicon('commerce.order') . ' ' . $this->adapter->lexicon('commerce.created_on'));
        $headers[] = new Header('order_class_key', $this->adapter->lexicon('commerce.order') . ' ' . $this->adapter->lexicon('commerce.class_key'));

        $headers[] = new Header('user', $this->adapter->lexicon('commerce.user'));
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
        $headers[] = new Header('billing_address_notes', $this->adapter->lexicon('commerce.billing') . ' ' . $this->adapter->lexicon('commerce.address.notes'));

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
        $headers[] = new Header('shipping_address_notes', $this->adapter->lexicon('commerce.shipping') . ' ' . $this->adapter->lexicon('commerce.address.notes'));

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comOrderItem');
        $c->leftJoin('comOrder', 'Order');
        $c->leftJoin('modUser', 'User', 'Order.user = User.id');
        $c->leftJoin('comProduct', 'Product');
        $c->leftJoin('comOrderAddress', 'BillingAddress', 'comOrderItem.order = BillingAddress.order AND BillingAddress.type = \'billing\'');
        $c->leftJoin('comOrderAddress', 'ShippingAddress', 'comOrderItem.order = ShippingAddress.order AND ShippingAddress.type = \'shipping\'');

        $c->select($this->adapter->getSelectColumns('comOrderItem', 'comOrderItem'));
        $c->select($this->adapter->getSelectColumns('comOrder', 'Order', 'order_', ['id', 'reference', 'received_on', 'created_on', 'class_key']));
        $c->select($this->adapter->getSelectColumns('modUser', 'User', 'user_', ['id', 'username']));
        $c->select($this->adapter->getSelectColumns('comProduct', 'Product', 'product_', ['id', 'sku', 'name', 'price', 'class_key']));
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'BillingAddress', 'billing_address_'));
        $c->select($this->adapter->getSelectColumns('comOrderAddress', 'ShippingAddress', 'shipping_address_'));
        if ($product = $this->getOption('product')) {
            $c->where(['product' => $product]);
        }
        $c->where([
            'Order.test' => $this->commerce->isTestMode(),
            'Order.class_key:IN' => ['comProcessingOrder', 'comCompletedOrder'],
        ]);
        if ($classKey = $this->getOption('class_key')) {
            $c->where([
                'class_key' => $classKey
            ]);
        }

        /** @var \comOrderItem $orderItem */
        foreach ($this->adapter->getIterator('comOrderItem', $c) as $orderItem) {
            $data = $orderItem->toArray('', false, true);

            $data['user'] = $data['user_username'] ?: ($data['user'] > 0 ? $data['user'] : '');
            $data['order_created_on'] = date(DATE_ATOM, $data['order_created_on']);
            $data['order_received_on'] = $data['order_received_on'] > 0 ? date(DATE_ATOM, $data['order_received_on']) : '';

            $rows[] = new Row($data);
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
