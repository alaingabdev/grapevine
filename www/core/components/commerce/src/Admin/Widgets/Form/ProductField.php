<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class ProductField extends TextField
{
    protected $options = [];
    protected $parentClass;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->getProducts();
        parent::__construct($commerce, $options);
    }

    public function getProducts()
    {
        $c = $this->adapter->newQuery('comProduct');
        $c->where([
            'removed' => false
        ]);
        $c->select($this->adapter->getSelectColumns('comProduct', 'comProduct', '', ['id', 'sku', 'name', 'stock']));
        $c->sortby('sku', 'ASC');
        $c->sortby('name', 'ASC');
        /** @var \comProduct $product */
        foreach ($this->adapter->getIterator('comProduct', $c) as $product) {
            $this->options[] = [
                'value' => $product->get('id'),
                'label' => '[' . $product->get('sku') . '] ' . $product->get('name')
            ];
        }
    }

    public function isValidValue($value)
    {
        foreach ($this->options as $option) {
            if ($option['value'] === (int)$value) {
                return true;
            }
        }
        return false;
    }

    public function getOptions()
    {
        return $this->options;
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/select.twig', ['field' => $this]);
    }
}
