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
 * @deprecated
 */
class comOrderItemShippingAdjustment extends comOrderItemAdjustment
{
    public function __construct(xPDO &$xpdo)
    {
        parent::__construct($xpdo);

        trigger_error('comOrderItemShippingAdjustment has never been functional and should not be used.', E_USER_DEPRECATED);
    }
}
