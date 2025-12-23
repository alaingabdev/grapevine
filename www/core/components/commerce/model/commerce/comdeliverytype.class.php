<?php

use modmore\Commerce\Traits\SoftDelete;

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
class comDeliveryType extends comSimpleObject
{
    use SoftDelete;

    /** @var array */
    public static $translatableFields = ['name', 'checkout_description'];

    public const SHIPPING_STEP_REQUIRED = 'required';
    public const SHIPPING_STEP_NEVER = 'never';
    public const SHIPPING_STEP_DEPENDS = 'depends';
}
