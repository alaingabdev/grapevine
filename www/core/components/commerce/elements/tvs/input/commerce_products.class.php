<?php
/**
 * Commerce custom Template Variable
 *
 * Class CommerceInputRender
 */
class CommerceProductsInputRender extends modTemplateVarInputRender {
    /** @var Commerce */
    public $commerce;

    /**
     * Get lexicon topics for this TV.
     * @return array
     */
    public function getLexiconTopics() {
        return array('commerce:default');
    }

    /**
     * @param string $value
     * @param array $params
     * @return mixed|string
     */
    public function render($value, array $params = array()) {
        /**
         * Get the Commerce service class.
         */
        $corePath = $this->modx->getOption('commerce.core_path', null, $this->modx->getOption('core_path').'components/commerce/');
        $this->commerce = $this->modx->getService('commerce', 'Commerce', $corePath . 'model/commerce/');
        if (!($this->commerce instanceof Commerce)) {
            $this->modx->log(modX::LOG_LEVEL_ERROR, '[Commerce] Error loading Commerce service class.');
            return parent::render($value, $params);
        }

        if ($this->modx->resource) {
            $this->commerce->setResource($this->modx->resource);
        }

        $generator = new \modmore\Commerce\Admin\Generator($this->commerce);
        $generator->collectPages();
        $versionString = '?v=' . (string)$this->commerce->version;

        $html = $generator->collectHTMLFragments();
        foreach ($html as $fragment) {
            $this->modx->controller->addHtml($fragment);
        }

        $css = $generator->collectCSS();
        foreach ($css as $url) {
            $this->modx->controller->addCss($url . $versionString);
        }

        $js = $generator->collectJavaScript();
        foreach ($js as $url) {
            $this->modx->controller->addJavascript($url . $versionString);
        }

        $this->modx->controller->addHtml('<script type="text/html" id="commerce-modal-template">' . $this->commerce->view()->render('admin/modal.twig') . '</script>');

        parent::render($value, $params);

        $phs = $this->modx->controller->getPlaceholders();
        $phs['products'] = [];

        // Get the product info into placeholders for basic rendering
        $value = $this->tv->get('value');
        $ids = array_filter(array_map('trim', explode(',', $value)));

        if (count($ids) > 0) {
            $c = $this->commerce->adapter->newQuery('comProduct');
            $c->where([
                'id:IN' => $ids,
                'AND:removed:=' => false
            ]);
            $c->sortby('FIELD(id, ' . implode(',', $ids) . ')');
            /** @var comProduct[] $products */
            $products = $this->commerce->adapter->getCollection('comProduct', $c);
            foreach ($products as $product) {
                $p = $product->toArray();
                if ($taxGroup = $product->getTaxGroup()) {
                    $p['tax_group'] = $taxGroup->toArray();
                }
                if ($deliveryType = $product->getDeliveryType()) {
                    $p['delivery_type'] = $deliveryType->toArray();
                }
                $p['extra'] = $product->getTVExtraInformation();
                $p['prices'] = [];
                foreach ($this->commerce->getEnabledCurrencies() as $currency) {
                    $pricing = $product->getPricing($currency);
                    $p['prices'][] = $pricing->getRegularPrice()->format();
                }
                $phs['products'][] = $p;
            }
        }
        return $this->commerce->view()->render('admin/tvs/products.twig', $phs);
    }

    /**
     * Returns the template path to load.
     * @return string
     */
    public function getTemplate() {
        return '';
    }
}
return 'CommerceProductsInputRender';
