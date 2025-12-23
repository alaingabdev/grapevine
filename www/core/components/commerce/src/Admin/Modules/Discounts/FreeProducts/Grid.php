<?php

namespace modmore\Commerce\Admin\Modules\Discounts\FreeProducts;

use modmore\Commerce\Admin\Util\AvailabilityRenderer;

class Grid extends \modmore\Commerce\Admin\Modules\Discounts\Grid
{
    protected $classKey = 'comFreeProductDiscount';
    protected $classKeyAction = 'free_products';

    public function prepareItem(\comDiscount $discount)
    {
        $item = parent::prepareItem($discount);

        // Fetch the name of the product that is free
        $productCount = $this->adapter->getCount('comProduct', ['id:IN' => explode(',', $discount->get('products'))]);
        $product = $this->adapter->getObject('comProduct', $discount->get('products'));
        if ($product instanceof \comProduct) {
            $item['target'] = '<a href="' . $this->adapter->makeAdminUrl('product/update', ['id' => $product->get('id')]) . '" class="commerce-ajax-modal">' . $this->encode($product->get('name')) . '</a>';
            $item['target'] .= $productCount > 1 ? '<br><small>+' . ($productCount - 1)  . ' ' . $this->adapter->lexicon('commerce.products') . '</small>' : '';
        }

        return $item;
    }

    /**
     * @param $item
     * @return mixed
     */
    protected function getOrdersBetween($item)
    {
        return (new AvailabilityRenderer($this->commerce))
            ->renderOrderOptions(
                $item['minimum_order_total'],
                $item['maximum_order_total'],
                $item['minimum_order_items'],
                $item['maximum_order_items']
            );
    }


    public function getColumns(array $options = array())
    {
        $columns = parent::getColumns($options);

        // Remove the discount column, since it is a static 100% for free products
        return array_filter($columns, function ($column) {
            return $column->getName() !== 'discount';
        });
    }
}
