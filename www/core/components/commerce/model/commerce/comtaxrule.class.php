<?php

use modmore\Commerce\Taxes\Condition;
use modmore\Commerce\Taxes\RateProvider;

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
class comTaxRule extends comSimpleObject
{
    /** @var array */
    public static $translatableFields = ['rate_provider_options.name'];

    public function isApplicableTo(comOrder $order)
    {
        $results = [];

        $conditions = $this->getConditions();
        foreach ($conditions as $condition) {
            $results[] = $condition->check($order);
        }

        $hasMissingChecks = in_array(null, $results, true);
        $hasFailedChecks = in_array(false, $results, true);
        return !$hasFailedChecks && !$hasMissingChecks;
    }

    /**
     * @return Condition[]
     */
    public function getConditions()
    {
        /** @var array $def */
        $def = $this->get('conditions');
        if (!is_array($def)) {
            $def = [
                [
                    'condition' => 'always',
                ],
            ];
        }

        $conditions = [];
        foreach ($def as $definition) {
            $conditions[] = new Condition($this->commerce, $definition);
        }
        return $conditions;
    }

    public function getRateProvider()
    {
        $provider = $this->get('rate_provider');
        if (!class_exists($provider)) {
            $this->adapter->log(1, 'Rate Provider class ' . $provider . ' cant be loaded for tax rule ' . $this->get('id'));
            return false;
        }

        /** @var RateProvider $instance */
        $instance = new $provider($this->commerce);
        $instance->setRule($this);

        $opts = $this->get('rate_provider_options');
        if (!is_array($opts)) {
            $opts = [];
        }
        $instance->setOptions($opts);

        return $instance;
    }
}
