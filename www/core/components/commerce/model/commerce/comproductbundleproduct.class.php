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
class comProductBundleProduct extends comSimpleObject
{
    /** @var comProduct */
    protected $product;

    public function setProduct(comProduct $product)
    {
        $this->product = $product;
    }

    /**
     * @return null|comProduct
     */
    public function getProduct()
    {
        if (!$this->product) {
            $this->product = $this->adapter->getObject('comProduct', ['id' => $this->get('product')]);
        }
        return $this->product;
    }
}
