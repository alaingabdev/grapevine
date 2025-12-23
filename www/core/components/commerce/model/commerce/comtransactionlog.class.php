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
class comTransactionLog extends comSimpleObject
{
    public const SOURCE_CHECKOUT = 'checkout';
    public const SOURCE_WEBHOOK = 'webhook';
    public const SOURCE_GATEWAY = 'gateway';
    public const SOURCE_INTERNAL = 'internal';
    public const SOURCE_DASHBOARD = 'dashboard';
}
