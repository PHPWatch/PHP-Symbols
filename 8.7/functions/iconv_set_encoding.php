<?php

return array (
  'type' => 'function',
  'name' => 'iconv_set_encoding',
  'meta' => 
  array (
    'type' => 'function',
    'name' => 'iconv_set_encoding',
    'description' => '',
    'keywords' => 
    array (
    ),
    'deprecated' => true,
    'resources' => 
    array (
      0 => 
      array (
        'name' => 'iconv_set_encoding function (php.net)',
        'url' => 'https://www.php.net/manual/function.iconv-set-encoding.php',
      ),
    ),
  ),
  'doc' => false,
  'parameters' => 
  array (
  ),
  'return' => 
  array (
    'type' => 'ReflectionNamedType',
    'nullable' => false,
  ),
  'extension' => 'iconv',
  'toString' => 'Function [ <internal, deprecated:iconv> function iconv_set_encoding ] {

  - Parameters [2] {
    Parameter #0 [ <required> string $type ]
    Parameter #1 [ <required> string $encoding ]
  }
  - Return [ bool ]
}
',
  'attributes' => 
  array (
    '__self' => 
    array (
      0 => 
      array (
        'attribute' => 'Deprecated',
        'params' => 
        array (
          'since' => '8.7',
          'message' => 'use internal_encoding, input_encoding, and output_encoding INI settings instead',
        ),
      ),
    ),
  ),
);
