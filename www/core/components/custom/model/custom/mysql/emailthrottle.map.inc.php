<?php
$xpdo_meta_map['EmailThrottle']= array (
  'package' => 'custom',
  'version' => '1.1',
  'table' => 'email_throttle',
  'extends' => 'xPDOObject',
  'tableMeta' => 
  array (
    'engine' => 'InnoDB',
  ),
  'fields' => 
  array (
    'emailID' => NULL,
    'email' => NULL,
    'from' => NULL,
    'from_name' => NULL,
    'email_type' => NULL,
    'subject' => NULL,
    'message' => NULL,
    'message_text_only' => NULL,
    'email_time' => NULL,
    'file_attach' => NULL,
  ),
  'fieldMeta' => 
  array (
    'emailID' => 
    array (
      'dbtype' => 'int',
      'precision' => '7',
      'phptype' => 'integer',
      'null' => false,
      'index' => 'pk',
      'generated' => 'native',
    ),
    'email' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '100',
      'phptype' => 'string',
      'null' => false,
    ),
    'from' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '100',
      'phptype' => 'string',
      'null' => false,
    ),
    'from_name' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '100',
      'phptype' => 'string',
      'null' => false,
    ),
    'email_type' => 
    array (
      'dbtype' => 'char',
      'precision' => '5',
      'phptype' => 'string',
      'null' => false,
    ),
    'subject' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '100',
      'phptype' => 'string',
      'null' => false,
    ),
    'message' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
    ),
    'message_text_only' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
    ),
    'email_time' => 
    array (
      'dbtype' => 'int',
      'precision' => '16',
      'phptype' => 'integer',
      'null' => false,
    ),
    'file_attach' => 
    array (
      'dbtype' => 'varchar',
      'precision' => '120',
      'phptype' => 'string',
      'null' => true,
    ),
  ),
  'indexes' => 
  array (
    'PRIMARY' => 
    array (
      'alias' => 'PRIMARY',
      'primary' => true,
      'unique' => true,
      'type' => 'BTREE',
      'columns' => 
      array (
        'emailID' => 
        array (
          'length' => '',
          'collation' => 'A',
          'null' => false,
        ),
      ),
    ),
  ),
);
