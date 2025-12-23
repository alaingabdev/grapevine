<?php

namespace modmore\Commerce\Admin\Dashboard\TopProducts;

use modmore\Commerce\Admin\Widgets\HtmlWidget;

abstract class TopProducts extends HtmlWidget
{
    public $title = 'commerce.top_5_products';
    protected $sortField = '';
    protected $limit = 5;

    public function getHtml(array $options = [])
    {
        if (!empty($limit = $options['limit'])) {
            $this->limit = $limit;
        }
        return $this->commerce->view()->render('admin/dashboard/top5products.twig', [
            'products' => $this->getCachedTopProducts()
        ]);
    }

    protected function getCachedTopProducts()
    {
        $cache = $this->adapter->getCacheService('commerce_dashboard');
        $item = $cache->getItem('topproducts_' . $this->sortField);
        if ($item->isHit()) {
            return $item->get();
        }
        $value = $this->getTopProducts();
        $item->set($value);
        $item->expiresAfter(new \DateInterval('PT2H'));
        $cache->save($item);
        return $value;
    }

    /**
     * Gets the list of top performing comProduct records and their total revenue and quantity counts.
     *
     * @return array
     */
    protected function getTopProducts()
    {
        $c = $this->adapter->newQuery(\comProduct::class);
        $c->leftJoin(\comOrderItem::class, 'OrderItems', 'comProduct.id = OrderItems.product');
        $c->leftJoin(\comOrder::class, 'Order', 'OrderItems.order = Order.id');
        $c->select($this->adapter->getSelectColumns(
            \comProduct::class,
            'comProduct',
            '',
            ['id', 'name', 'sku', 'total', 'image']
        ));

        // Limit to orders in the current mode, and ignore draft and cancelled orders
        $c->where([
            'Order.test' => $this->commerce->isTestMode(),
            'AND:Order.class_key:NOT IN' => [\comCartOrder::class, \comCancelledOrder::class]
        ]);
        // Get the total spent on orders for this product
        $c->select(['SUM(OrderItems.total) as total']);
        $c->select(['SUM(OrderItems.quantity) as total_quantity']);

        // Group is necessary for the total
        $c->groupby('comProduct.id');
        $c->groupby('comProduct.class_key');
        $c->groupby('comProduct.name');
        $c->groupby('comProduct.sku');

        // This filters out non-existant products (e.g. after importing order information)
        $c->where(['id:>' =>  0]);
        $c->sortby($this->sortField, 'DESC');
        $c->limit($this->limit);

        $results = [];
        $collection = $this->adapter->getCollection(\comProduct::class, $c);
        foreach ($collection as $product) {
            $result = $product->toArray('', false, true);
            $result['image_placeholder'] = $this->commerce->config['assets_url'] . 'images/image-placeholder.svg';
            $result['image'] = $result['image'] ?: $result['image_placeholder'];
            $result['sort_field'] = $this->sortField;
            $result['total_formatted'] = $product->formatValue($result['total'], 'financial');
            $results[] = $result;
        }
        return $results;
    }
}
