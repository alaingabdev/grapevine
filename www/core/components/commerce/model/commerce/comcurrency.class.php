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
class comCurrency extends comSimpleObject
{
    /**
     * @param int $value The price (in the smallest subunits) to format.
     * @return string
     */
    public function format($value)
    {
        $prefix = $this->get('prefix');
        $suffix = $this->get('suffix');
        $decimalPoint = $this->get('decimal_point');
        $thousandsSep = $this->get('thousands_separator');
        $subunits = $this->get('subunits');
        $divisor = 1;
        $i = 0;
        while ($i < $subunits) {
            $i++;
            $divisor *= 10;
        }
        return $prefix . number_format($value / $divisor, $subunits, $decimalPoint, $thousandsSep) . $suffix;
    }
}
