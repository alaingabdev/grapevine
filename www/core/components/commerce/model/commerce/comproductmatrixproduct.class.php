<?php

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comProductMatrixProduct extends comProduct
{
    public static $visibleType = false;
    protected $_matrix;

    public function getModelFields()
    {
        $skipFields = ['sku', 'name', 'description', 'tax_group', 'delivery_type', 'weight_unit'];

        if ($matrix = $this->getMatrix()) {
            if (!$matrix->get('overwrite_sku')) {
                $skipFields = array_diff($skipFields, ['sku']);
            }
            if (!$matrix->get('overwrite_name')) {
                $skipFields = array_diff($skipFields, ['name']);
            }
            if (!$matrix->get('overwrite_description')) {
                $skipFields = array_diff($skipFields, ['description']);
            }
        }

        $fields = parent::getModelFields();

        $fields = array_filter($fields, function ($field) use ($skipFields) {
            return !in_array($field->getName(), $skipFields, true);
        });

        return $fields;
    }

    public function getEditCatalogLink()
    {
        if ($matrix = $this->getMatrix()) {
            return $matrix->getPrincipalManagerLink();
        }
        return false;
    }

    public function getLink()
    {
        if ($matrix = $this->getMatrix()) {
            return $matrix->getPrincipalViewLink();
        }
        return false;
    }

    /**
     * @return false|comProductMatrix
     */
    public function getMatrix()
    {
        if ($this->_matrix instanceof comProductMatrix) {
            return $this->_matrix;
        }

        $matrix = $this->adapter->getObject('comProductMatrix', [
            'id' => $this->get('matrix')
        ]);
        if ($matrix instanceof comProductMatrix) {
            $this->_matrix = $matrix;
            return $this->_matrix;
        }
        return false;
    }
}
