--TEST--
debug_zval_dump(): property names are not cut at a NUL byte
--FILE--
<?php
$object = json_decode('{"a\u0000b":1,"a\u0000c":2}');
ob_start();
debug_zval_dump($object);
echo str_replace("\0", '\0', ob_get_clean());
?>
--EXPECTF--
object(stdClass)#%d (2) refcount(2){
  ["a\0b"]=>
  int(1)
  ["a\0c"]=>
  int(2)
}
