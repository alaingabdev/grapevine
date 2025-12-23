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
class comTaxGroup extends comSimpleObject
{
    /** @var array */
    public static $translatableFields = ['name'];

    public function findApplicableRule(comOrder $order)
    {
        $c = $this->adapter->newQuery('comTaxRule');
        $c->where([
            'group' => $this->get('id'),
        ]);
        $c->sortby('priority', 'ASC');

        /** @var comTaxRule[] $rules */
        $rules = $this->adapter->getCollection('comTaxRule', $c);
        foreach ($rules as $rule) {
            if ($rule->isApplicableTo($order)) {
                return $rule;
            }
        }
        return false;
    }
}
