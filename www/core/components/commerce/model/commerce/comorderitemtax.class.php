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
class comOrderItemTax extends comSimpleObject
{
    public function set($k, $v = null, $vType = '')
    {
        $return = parent::set($k, $v, $vType);

        if (in_array($k, ['taxed_amount', 'percentage', 'is_inclusive'], true)) {
            $inclusive = $this->get('is_inclusive');
            $taxed = $this->get('taxed_amount'); // e.g € 50 (5000)
            $percentage = $this->get('percentage'); // e.g. 21%
            if ($inclusive) {
                $tax = round($taxed / (100 + $percentage) * $percentage);
                $this->set('tax_amount', $tax);
            } else {
                $tax = round($taxed * ($percentage / 100)); // e.g. 10,50 (1050)
                $this->set('tax_amount', $tax);
            }
        }

        return $return;
    }
}
