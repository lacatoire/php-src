--TEST--
array_diff_assoc() and array_intersect_assoc() with int values
--FILE--
<?php
var_dump(array_diff_assoc([1, 10, 100, -5, PHP_INT_MAX], [1, 9, 100, -5, PHP_INT_MAX]));
var_dump(array_intersect_assoc([1, 10, 100, -5, PHP_INT_MAX], [1, 9, 100, -5, PHP_INT_MAX]));
var_dump(array_diff_assoc([1, 2], ['1', 2.0, 3]));
?>
--EXPECT--
array(1) {
  [1]=>
  int(10)
}
array(4) {
  [0]=>
  int(1)
  [2]=>
  int(100)
  [3]=>
  int(-5)
  [4]=>
  int(9223372036854775807)
}
array(0) {
}
