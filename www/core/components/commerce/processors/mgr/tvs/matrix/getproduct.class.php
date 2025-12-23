<?php

class CommerceTvsProductMatrixGetProductsProcessor extends modProcessor {
    /** @var  Commerce */
    protected $commerce;

    public function initialize()
    {
        $path = $this->modx->getOption('commerce.core_path', null, MODX_CORE_PATH . 'components/commerce/') . 'model/commerce/';
        $params = ['mode' => $this->modx->getOption('commerce.mode')];
        $this->commerce = $this->modx->getService('commerce', 'Commerce', $path, $params);
        return $this->commerce instanceof Commerce;
    }
    public function process()
    {
        $productIds = (int)$this->getProperty('products');
        $c = $this->modx->newQuery('comProduct');
        $c->where([
            'id:IN' => explode(',', $productIds),
            'removed' => false,
        ]);
        $result = [];
        foreach ($this->modx->getIterator('comProduct', $c) as $product) {
            $phs = [
                'product' => $product->toArray(),
            ];
            if ($taxGroup = $product->getTaxGroup()) {
                $phs['product']['tax_group'] = $taxGroup->toArray();
            }
            if ($deliveryType = $product->getDeliveryType()) {
                $phs['product']['delivery_type'] = $deliveryType->toArray();
            }
            $phs['product']['extra'] = $product->getTVExtraInformation();
            try {
                $result[$product->get('id')] = $this->commerce->view()->render('admin/tvs/products/item.twig', $phs);
            } catch (\modmore\Commerce\Exceptions\ViewException $e) {
                $result[$product->get('id')] = $e->getMessage();
            }
        }

        return $result;
    }
}
return 'CommerceTvsProductMatrixGetProductsProcessor';