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

$xpdo_meta_map['comProductMatrixProduct']= array (
  'package' => 'commerce',
  'version' => '1.1',
  'extends' => 'comProduct',
  'fields' => 
  array (
    'matrix' => 0,
    'column' => 0,
    'row' => 0,
  ),
  'fieldMeta' => 
  array (
    'matrix' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => true,
      'default' => 0,
    ),
    'column' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => true,
      'default' => 0,
    ),
    'row' => 
    array (
      'dbtype' => 'int',
      'precision' => '10',
      'phptype' => 'integer',
      'null' => true,
      'default' => 0,
    ),
  ),
  'indexes' => 
  array (
    'matrix' => 
    array (
      'alias' => 'matrix',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'matrix' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
    'column' => 
    array (
      'alias' => 'column',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'column' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
    'row' => 
    array (
      'alias' => 'row',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'row' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
  ),
  'aggregates' => 
  array (
    'Matrix' => 
    array (
      'class' => 'comProductMatrix',
      'local' => 'matrix',
      'foreign' => 'id',
      'cardinality' => 'one',
      'owner' => 'foreign',
    ),
    'Column' => 
    array (
      'class' => 'comProductMatrixColumn',
      'local' => 'column',
      'foreign' => 'id',
      'cardinality' => 'one',
      'owner' => 'foreign',
    ),
    'Row' => 
    array (
      'class' => 'comProductMatrixRow',
      'local' => 'row',
      'foreign' => 'id',
      'cardinality' => 'one',
      'owner' => 'foreign',
    ),
  ),
);
