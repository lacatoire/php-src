--TEST--
array_merge(): result is packed when the first array has only integer keys
--FILE--
<?php
$list = [3 => 'c', 1 => 'a', 2 => 'b'];
debug_zval_dump(array_merge($list));
debug_zval_dump(array_merge($list, ['d']));
debug_zval_dump(array_merge($list, ['k' => 'e']));
$mixed = [3 => 'c', 'k' => 'a', 2 => 'b'];
debug_zval_dump(array_merge($mixed));
?>
--EXPECT--
array(3) packed refcount(1){
  [0]=>
  string(1) "c" interned
  [1]=>
  string(1) "a" interned
  [2]=>
  string(1) "b" interned
}
array(4) packed refcount(1){
  [0]=>
  string(1) "c" interned
  [1]=>
  string(1) "a" interned
  [2]=>
  string(1) "b" interned
  [3]=>
  string(1) "d" interned
}
array(4) refcount(1){
  [0]=>
  string(1) "c" interned
  [1]=>
  string(1) "a" interned
  [2]=>
  string(1) "b" interned
  ["k"]=>
  string(1) "e" interned
}
array(3) refcount(1){
  [0]=>
  string(1) "c" interned
  ["k"]=>
  string(1) "a" interned
  [1]=>
  string(1) "b" interned
}
