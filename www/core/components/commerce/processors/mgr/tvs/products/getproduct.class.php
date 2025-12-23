<?php

class CommerceTvsProductsGetProductProcessor extends modProcessor {
    /** @var  Commerce */
    protected $commerce;

    public function initialize()
    {
        $path = $this->modx->getOption('commerce.core_path', null, MODX_CORE_PATH . 'components/commerce/') . 'model/commerce/';
        $params = ['mode' => $this->modx->getOption('commerce.mode')];
        $this->commerce = $this->modx->getService('commerce', 'Commerce', $path, $params);
        if (!($this->commerce instanceof Commerce)) {
            return 'Commerce can\'t be loaded.';
        }
        $wctx = (string)$this->getProperty('wctx', 'web');
        $this->commerce->setWorkingContext($wctx);
        return true;
    }
    public function process()
    {
        $productId = (int)$this->getProperty('product');
        $product = $this->modx->getObject('comProduct', [
            'id' => $productId,
            'removed' => false,
        ]);

        if ($product instanceof comProduct) {
            $p = $product->toArray();
            if ($taxGroup = $product->getTaxGroup()) {
                $p['tax_group'] = $taxGroup->toArray();
            }
            if ($deliveryType = $product->getDeliveryType()) {
                $p['delivery_type'] = $deliveryType->toArray();
            }
            $p['prices'] = [];
            foreach ($this->commerce->getEnabledCurrencies() as $currency) {
                $pricing = $product->getPricing($currency);
                $p['prices'][] = $pricing->getRegularPrice()->format();
            }
            $p['extra'] = $product->getTVExtraInformation();
            try {
                return $this->commerce->view()->render('admin/tvs/products/item.twig', ['product' => $p]);
            } catch (\modmore\Commerce\Exceptions\ViewException $e) {
                return $e->getMessage();
            }
        }
        return 'Product not found';
    }
}
return 'CommerceTvsProductsGetProductProcessor';