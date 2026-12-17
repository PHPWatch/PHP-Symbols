<?php

return array (
  'type' => 'function',
  'name' => 'iconv_get_encoding',
  'meta' => 
  array (
    'type' => 'function',
    'name' => 'iconv_get_encoding',
    'description' => '',
    'keywords' => 
    array (
    ),
    'deprecated' => true,
    'resources' => 
    array (
      0 => 
      array (
        'name' => 'iconv_get_encoding function (php.net)',
        'url' => 'https://www.php.net/manual/function.iconv-get-encoding.php',
      ),
    ),
  ),
  'doc' => false,
  'parameters' => 
  array (
  ),
  'return' => 
  array (
    'type' => 'ReflectionUnionType',
    'nullable' => false,
  ),
  'extension' => 'iconv',
  'toString' => 'Function [ <internal, deprecated:iconv> function iconv_get_encoding ] {

  - Parameters [1] {
    Parameter #0 [ <optional> string $type = "all" ]
  }
  - Return [ array|string|false ]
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
