<?php

use modmore\Commerce\Services\Scheduler\Interfaces\IntervalInterface;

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
class comSchedulerTask extends comSimpleObject
{
    public const STATUS_FAILED = -1;
    public const STATUS_READY = 0;
    public const STATUS_PROCESSING = 1;
    public const STATUS_COMPLETE = 2;

    public const TYPE_ALL = 0;
    public const TYPE_SINGLE = 1;
    public const TYPE_REPEAT = 2;

    protected $interval;

    public function setInterval(IntervalInterface $interval)
    {
        $this->interval = $interval;
    }

    public function getInterval()
    {
        return $this->interval;
    }
}
