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
 * @package commerce-maps
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */

$xpdo_meta_map['comProductBundle']= array (
  'package' => 'commerce',
  'version' => '1.1',
  'extends' => 'comProduct',
  'fields' => 
  array (
  ),
  'fieldMeta' => 
  array (
  ),
  'aggregates' => 
  array (
    'Products' => 
    array (
      'class' => 'comProductBundleProduct',
      'local' => 'id',
      'foreign' => 'bundle',
      'cardinality' => 'many',
      'owner' => 'local',
    ),
  ),
);
