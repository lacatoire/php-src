--TEST--
array_column() throws when the next element cannot be appended after an index of PHP_INT_MAX
--FILE--
<?php
try {
    var_dump(array_column([['a' => 's1', 'i' => PHP_INT_MAX], ['a' => str_repeat('s', 3) . 'x'], ['a' => 's3']], 'a', 'i'));
} catch (Error $e) {
    echo get_class($e), ': ', $e->getMessage(), "\n";
}
var_dump(array_column([['a' => 's1', 'i' => 5], ['a' => 's2']], 'a', 'i'));
?>
--EXPECT--
Error: Cannot add element to the array as the next element is already occupied
array(2) {
  [5]=>
  string(2) "s1"
  [6]=>
  string(2) "s2"
}
