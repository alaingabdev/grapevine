<?php
/**
 * Commerce custom Template Variable
 *
 * Class CommerceInputRender
 */
class CommerceMatrixInputRender extends modTemplateVarInputRender {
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

        if ($this->modx->resource && $this->modx->resource->get('id') > 0) {
            $this->commerce->setResource($this->modx->resource);
        }
        else {
            return $this->commerce->adapter->lexicon('commerce.matrix.save_resource_first');
        }

        $currency = $this->commerce->currency;
        if (!$currency) {
            $currency = $this->commerce->adapter->newObject('comCurrency');
        }

        $config = [
            'connector_url' => $this->commerce->config['connector_url'],
        ];

        $this->modx->controller->addHtml('<script type="text/html" id="commerce-modal-template">' . $this->commerce->view()->render('admin/modal.twig') . '</script>');
        $this->modx->controller->addHtml('<script type="text/javascript">window.Commerce = window.Commerce || {}; Commerce.Currency = ' . json_encode($currency->toArray()) . '; Commerce.config = ' . json_encode($config) . ';</script>');

        $versionString = '?v=' . (string)$this->commerce->version;
        $this->modx->controller->addCss($this->commerce->config['assets_url'] . 'backend/semantic/dist/semantic.min.css' . $versionString);
        $this->modx->controller->addCss($this->commerce->config['assets_url'] . 'backend/bower_components/choices.js/assets/styles/css/choices.custom.css' . $versionString);
        $this->modx->controller->addCss($this->commerce->config['assets_url'] . 'backend/dist/flag-icons/css/flag-icons.min.css' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/bower_components/promise-polyfill/promise.min.js' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/bower_components/chart.js/dist/Chart.bundle.js' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/bower_components/dragula.js/dist/dragula.js' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/dist/polyfills.js' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/bower_components/choices.js/assets/scripts/dist/choices.min.js' . $versionString);
        $this->modx->controller->addJavascript($this->commerce->config['assets_url'] . 'backend/dist/commerce.js' . $versionString);

        parent::render($value, $params);

        $matrix = $this->commerce->adapter->getObject('comProductMatrix', [
            'id' => (int)$this->tv->get('value')
        ]);
        if (!($matrix instanceof comProductMatrix)) {
            $matrix = $this->commerce->adapter->getObject('comProductMatrix', [
                'principal' => 'modResource',
                'principal_id' => $this->modx->resource->get('id'),
                'principal_field' => $this->tv->get('name'),
            ]);
        }
        if (!($matrix instanceof comProductMatrix)) {
            $matrix = $this->createNewMatrix($params);

            $this->tv->set('value', $matrix->get('id'));
            $this->tv->setValue($this->modx->resource->get('id'), $matrix->get('id'));
        }

        $params['tvid'] = $this->tv->get('id');
        $tv = new \modmore\Commerce\TVs\Matrix($this->commerce, $matrix, $params);

        // Make sure the matrix belongs to the current principal
        if ($matrix->get('principal') !== 'modResource'
            || $matrix->get('principal_id') !== $this->modx->resource->get('id')
            || $matrix->get('principal_field') !== $this->tv->get('name')
        ) {
            return $this->renderInvalidMatrix($matrix, $tv, $params);
        }

        return $tv->render();
    }

    private function renderInvalidMatrix(comProductMatrix $matrix, \modmore\Commerce\TVs\Matrix $tv, array $tvOptions = [])
    {
        $principal = $matrix->get('principal');
        $principalId = $matrix->get('principal_id');
        $principalField = $matrix->get('principal_field');
        $principalObj = $this->commerce->adapter->getObject($principal, [
            'id' => $principalId,
        ]);

        $principalName = $principal . ' #' . $principalId;
        if ($principalObj instanceof modResource || $principalObj instanceof \MODX\Revolution\modResource) {
            $principalName = $principalObj->get('pagetitle');
        }
        $principalName .= ' (' . $principalField . ')';

        $urlParameters = [
            'matrix' => $matrix->get('id'),
            'principal' => 'modResource',
            'principal_id' => $this->modx->resource->get('id'),
            'principal_field' => $this->tv->get('name'),
        ];

        $newUrl = $this->commerce->adapter->makeAdminUrl('matrix/create', [
            'principal' => 'modResource',
            'principal_id' => $this->modx->resource->get('id'),
            'principal_field' => $this->tv->get('name'),

            'column_name' => $tvOptions['column_attribute'],
            'row_name' => $tvOptions['row_attribute'],
            'sku_template' => $tvOptions['sku_template'],
            'name_template' => $tvOptions['name_template'],
        ]);
        return $tv->render([
            'is_invalid' => true,
            'principal' => $principal,
            'principal_id' => $principalId,
            'principal_field' => $principalField,
            'principal_name' => $principalName,

            'url_empty' => $newUrl,
            'url_duplicate' => $this->commerce->adapter->makeAdminUrl('matrix/duplicate', $urlParameters),
            'url_reassign' => $this->commerce->adapter->makeAdminUrl('matrix/reassign', $urlParameters),
        ]);
    }

    /**
     * Returns the template path to load.
     * @return string
     */
    public function getTemplate() {
        return '';
    }

    /**
     * @param array $params
     * @return comSimpleObject|null|object|xPDOObject
     */
    public function createNewMatrix(array $params)
    {
        $matrix = $this->commerce->adapter->newObject('comProductMatrix');
        $matrix->set('principal', 'modResource');
        $matrix->set('principal_id', $this->modx->resource->get('id'));
        $matrix->set('principal_field', $this->tv->get('name'));

        $defaultColumn = $this->commerce->getOption('column_attribute', $params,
            $this->commerce->adapter->lexicon('commerce.matrix.column'), true);
        $matrix->set('column_name', $defaultColumn);

        $defaultRow = $this->commerce->getOption('row_attribute', $params,
            $this->commerce->adapter->lexicon('commerce.matrix.row'), true);
        $matrix->set('row_name', $defaultRow);

        $defaultSkuTemplate = $this->commerce->getOption('sku_template', $params,
            '{{ column.sku }}-{{ row.sku }}', true);
        $matrix->set('sku_template', $defaultSkuTemplate);

        $defaultNameTemplate = $this->commerce->getOption('name_template', $params,
            '{{ column.name }} {{ row.name }}', true);
        $matrix->set('name_template', $defaultNameTemplate);

        $defaultDescriptionTemplate = $this->commerce->getOption('description_template', $params,
            '{{ column.description }} {{ row.description }}', true);
        $matrix->set('description_template', $defaultDescriptionTemplate);

        $matrix->set('tax_group', (int)$this->commerce->getOption('commerce.default_tax_group'));
        $matrix->set('delivery_type', (int)$this->commerce->getOption('commerce.default_delivery_type'));
        $matrix->set('weight_unit', (string)$this->commerce->getOption('commerce.default_weight_unit'));

        $matrix->save();

        return $matrix;
    }

}
return 'CommerceMatrixInputRender';
