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

$xpdo_meta_map['comOrderLock']= array (
  'package' => 'commerce',
  'version' => '1.1',
  'table' => 'commerce_order_lock',
  'extends' => 'xPDOObject',
  'fields' => 
  array (
    'target' => 0,
    'granted_on' => 0,
    'expires_on' => 0,
  ),
  'fieldMeta' => 
  array (
    'target' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => false,
      'default' => 0,
    ),
    'granted_on' => 
    array (
      'formatter' => 'datetime',
      'dbtype' => 'int',
      'precision' => '20',
      'phptype' => 'int',
      'null' => false,
      'default' => 0,
    ),
    'expires_on' => 
    array (
      'formatter' => 'datetime',
      'dbtype' => 'int',
      'precision' => '20',
      'phptype' => 'int',
      'null' => false,
      'default' => 0,
    ),
  ),
  'indexes' => 
  array (
    'target' => 
    array (
      'alias' => 'target',
      'primary' => true,
      'unique' => true,
      'type' => 'BTREE',
      'columns' => 
      array (
        'target' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
    'expires_on' => 
    array (
      'alias' => 'expires_on',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'expires_on' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
  ),
);
