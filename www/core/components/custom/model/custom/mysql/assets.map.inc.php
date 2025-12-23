<?php
$xpdo_meta_map['Assets']= array (
  'package' => 'custom',
  'version' => '1.1',
  'table' => 'assets',
  'extends' => 'xPDOSimpleObject',
  'tableMeta' => 
  array (
    'engine' => 'InnoDB',
  ),
  'fields' => 
  array (
    'topDirID' => NULL,
    'subDirID' => NULL,
    'subSubDirID' => NULL,
    'asset_name' => NULL,
    'asset_file' => NULL,
    'asset_image' => NULL,
    'asset_url' => NULL,
    'asset_type' => NULL,
    'asset_size' => NULL,
    'asset_date' => NULL,
    'asset_active' => NULL,
  ),
  'fieldMeta' => 
  array (
    'topDirID' => 
    array (
      'dbtype' => 'int',
      'precision' => '6',
      'phptype' => 'integer',
      'null' => false,
      'index' => 'index',
    ),
    'subDirID' => 
    array (
      'dbtype' => 'int',
      'precision' => '6',
      'phptype' => 'integer',
      'null' => false,
      'index' => 'index',
    ),
    'subSubDirID' => 
    array (
      'dbtype' => 'int',
      'precision' => '6',
      'phptype' => 'integer',
      'null' => false,
      'index' => 'index',
    ),
    'asset_name' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '150',
      'phptype' => 'string',
      'null' => false,
    ),
    'asset_file' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '150',
      'phptype' => 'string',
      'null' => false,
    ),
    'asset_image' => 
    array (
      'dbtype' => 'int',
      'precision' => '1',
      'phptype' => 'integer',
      'null' => false,
    ),
    'asset_url' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '120',
      'phptype' => 'string',
      'null' => false,
    ),
    'asset_type' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '10',
      'phptype' => 'string',
      'null' => false,
    ),
    'asset_size' => 
    array (
      'dbtype' => 'int',
      'precision' => '16',
      'phptype' => 'integer',
      'null' => false,
    ),
    'asset_date' => 
    array (
      'dbtype' => 'int',
      'precision' => '16',
      'phptype' => 'integer',
      'null' => false,
    ),
    'asset_active' => 
    array (
      'dbtype' => 'int',
      'precision' => '1',
      'phptype' => 'integer',
      'null' => false,
    ),
  ),
  'indexes' => 
  array (
    'topDirID' => 
    array (
      'alias' => 'topDirID',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'topDirID' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
    'subDirID' => 
    array (
      'alias' => 'subDirID',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'subDirID' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
    'subSubDirID' => 
    array (
      'alias' => 'subSubDirID',
      'primary' => false,
      'unique' => false,
      'type' => 'BTREE',
      'columns' => 
      array (
        'subSubDirID' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
  ),
);
