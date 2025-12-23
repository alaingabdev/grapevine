<?php

namespace modmore\Commerce\Admin\Products;

class LinkGrid extends Grid
{
    public function prepareItem(\comProduct $product)
    {
        $item = parent::prepareItem($product);

        // Remove link from SKU
        $item['sku'] = $this->encode($product->get('sku'));

        // Unset actions
        $item['actions'] = [];

        // Add a single select action
        $item['actions'][] = [
            'title' => $this->adapter->lexicon('commerce.product.select'),
            'callback' => true,
//            'icon' => 'icon-check-square-o',
        ];

        return $item;
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = parent::getTopToolbar($options);

        // Get rid of the "Add Product" button
        $toolbar = array_slice($toolbar, 1);
        return $toolbar;
    }
}
