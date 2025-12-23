<?php

use modmore\Commerce\TVs\Matrix;

class CommerceTvsProductMatrixRenderProcessor extends modProcessor {
    /** @var  Commerce */
    protected $commerce;

    public function initialize()
    {
        $path = $this->modx->getOption('commerce.core_path', null, MODX_CORE_PATH . 'components/commerce/') . 'model/commerce/';
        $params = ['mode' => $this->modx->getOption('commerce.mode')];
        $this->commerce =& $this->modx->getService('commerce', 'Commerce', $path, $params);
        return $this->commerce instanceof Commerce;
    }

    public function process()
    {
        $matrixId = (int)$this->getProperty('matrix', 0);
        $matrix = $this->commerce->adapter->getObject('comProductMatrix', ['id' => $matrixId]);
        if (!($matrix instanceof \comProductMatrix)) {
            return 'Matrix not found';
        }

        // Set the resource / working context to allow the right currency to be loaded
        if ($matrix->get('principal') === 'modResource') {
            $resource = $this->modx->getObject('modResource', ['id' => $matrix->get('principal_id')]);
            if ($resource instanceof modResource || $resource instanceof \MODX\Revolution\modResource) {
                $this->commerce->setResource($resource);
            }
        }

        $ins = new Matrix($this->commerce, $matrix, []);
        return $ins->renderTable();
    }
}
return 'CommerceTvsProductMatrixRenderProcessor';
