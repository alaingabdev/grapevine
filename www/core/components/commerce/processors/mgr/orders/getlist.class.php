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
 * @package commerce-processors
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */

/**
 * Gets a list of comOrder objects.
 */
class comOrderGetListProcessor extends modObjectGetListProcessor
{
    public $classKey = 'comOrder';
    public $defaultSortField = 'created_on';
    public $defaultSortDirection = 'DESC';

    /**
     * {@inheritDoc}
     * @return boolean
     */
    public function initialize()
    {
        return parent::initialize();
    }

    /**
     * Can be used to adjust the query prior to the COUNT statement
     *
     * @param xPDOQuery $c
     * @return xPDOQuery
     */
    public function prepareQueryBeforeCount(xPDOQuery $c)
    {
        return $c;
    }

    /**
     * @param xPDOObject $object
     *
     * @return array
     */
    public function prepareRow(xPDOObject $object)
    {
        $array = $object->toArray('', false, true);

        return $array;
    }
}
return 'comOrderGetListProcessor';
