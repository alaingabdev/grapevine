<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class ProductQuantityField extends Field
{
    public function isValidValue($value)
    {
        return is_array($value);
    }

    public function setValue($value)
    {
        if (is_array($value)) {
            foreach ($value as $k => $item) {
                if (empty($item['product']) || empty($item['quantity'])) {
                    unset($value[$k]);
                }
            }
        }
        $this->value = $value;

        return $this;
    }

    public function getHTML()
    {
        $c = $this->adapter->newQuery('comProduct');
        $c->where([
            'removed' => false
        ]);
        $c->select($this->adapter->getSelectColumns('comProduct', 'comProduct', '', ['id', 'sku', 'name', 'stock']));
        $c->sortby('sku', 'ASC');
        $c->sortby('name', 'ASC');
        $options = [];
        foreach ($this->adapter->getIterator('comProduct', $c) as $product) {
            $options[] = $product->get(['id', 'sku', 'name']);
        }
        return $this->commerce->view()->render('admin/widgets/fields/productquantity.twig', ['field' => $this, 'products' => $options]);
    }

    public function getValueAsArray()
    {
        $value = $this->getValue();
        if (is_array($value)) {
            return $value;
        }
        if ($array = json_decode($value, true)) {
            return $array;
        }
        return [];
    }
}
