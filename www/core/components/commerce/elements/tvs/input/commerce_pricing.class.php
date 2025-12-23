<?php

use modmore\Commerce\Admin\Widgets\Form\PricingField;
use modmore\Commerce\Pricing\ProductPricing;

/**
 * Commerce custom Template Variable
 *
 * Class CommerceInputRender
 */
class CommercePricingInputRender extends modTemplateVarInputRender {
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

        $enabledCurrencies = $this->commerce->getEnabledCurrencies();
        $pricingData = json_decode($value, true) ?: [];
        $prices = [];

        try {
            foreach ($enabledCurrencies as $currency) {
                $ck = $currency->get('alpha_code');
                $data = array_key_exists($ck, $pricingData) ? $pricingData[$ck] : [];
                if (!is_array($data)) {
                    $data = (array)json_decode($data, true);
                }
                $prices[$ck] = ProductPricing::unserialize($currency, $data);
            }
        }
        catch (Exception $e) {
            return $e->getMessage();
        }

        $field = new PricingField($this->commerce,[
            'name' => 'tv' . $this->tv->get('id') . '-by-currency',
            'label' => $this->commerce->adapter->lexicon('commerce.price'),
            'pricing' => $prices,
        ]);

        $phs['field_html'] = $field->getHTML();

        return $this->commerce->view()->render('admin/tvs/pricing.twig', $phs);
    }

    /**
     * Returns the template path to load.
     * @return string
     */
    public function getTemplate() {
        return '';
    }
}
return 'CommercePricingInputRender';
