--TEST--
SORT_NUMERIC compares integers above 2^53 exactly
--FILE--
<?php
$ids = [1234567890123456789, 1234567890123456788];
sort($ids, SORT_NUMERIC);
var_dump($ids);
var_dump(count(array_unique($ids, SORT_NUMERIC)));
rsort($ids, SORT_NUMERIC);
var_dump($ids);
?>
--EXPECT--
array(2) {
  [0]=>
  int(1234567890123456788)
  [1]=>
  int(1234567890123456789)
}
int(2)
array(2) {
  [0]=>
  int(1234567890123456789)
  [1]=>
  int(1234567890123456788)
}
