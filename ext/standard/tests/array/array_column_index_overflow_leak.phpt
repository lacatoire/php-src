--TEST--
array_column() does not leak the value of a row it cannot append
--FILE--
<?php
$list = range(1, 2);
var_dump(array_column([
    ['a' => 'first', 'i' => PHP_INT_MAX],
    ['a' => $list],
    ['a' => 'last'],
], 'a', 'i'));
?>
--EXPECT--
array(1) {
  [9223372036854775807]=>
  string(5) "first"
}
