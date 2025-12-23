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
class comSessionCartOrderItem extends comOrderItem
{
    /**
     * We don't actually want to, like, persist this one to the db. So we just return success.
     *
     * @param null $cacheFlag
     * @return bool
     */
    public function save($cacheFlag = null)
    {
        return true;
    }

    public function getOrder()
    {
        if ($this->order instanceof comOrder) {
            return $this->order;
        }
        if ($this->get('order') > 0) {
            return parent::getOrder();
        }

        $this->order = comOrder::loadUserOrder($this->commerce);
        return $this->order;
    }
}
