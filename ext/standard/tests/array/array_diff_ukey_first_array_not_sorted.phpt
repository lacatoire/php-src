--TEST--
array_diff_ukey(), array_diff_uassoc(): the first array is not sorted with the callback
--FILE--
<?php
$a = range(1, 1000);
$calls = 0;
$result = array_diff_ukey($a, [0], function ($x, $y) use (&$calls) { $calls++; return $x <=> $y; });
var_dump($calls, count($result));

$calls = 0;
$result = array_diff_uassoc($a, [0 => 1], function ($x, $y) use (&$calls) { $calls++; return $x <=> $y; });
var_dump($calls, count($result));

// Unsorted keys and several other arrays give the same result
$a = [5 => 'e', 1 => 'a', 4 => 'd', 2 => 'b', 3 => 'c'];
$cmp = fn($x, $y) => $x <=> $y;
var_dump(array_diff_ukey($a, [2 => 'x'], [4 => 'y', 9 => 'z'], $cmp));
var_dump(array_diff_uassoc($a, [2 => 'b', 5 => 'x'], [1 => 'a'], $cmp));
var_dump(array_udiff_uassoc($a, [3 => 'c', 4 => 'q'], fn($x, $y) => $x <=> $y, $cmp));
?>
--EXPECT--
int(1000)
int(999)
int(1000)
int(999)
array(3) {
  [5]=>
  string(1) "e"
  [1]=>
  string(1) "a"
  [3]=>
  string(1) "c"
}
array(3) {
  [5]=>
  string(1) "e"
  [4]=>
  string(1) "d"
  [3]=>
  string(1) "c"
}
array(4) {
  [5]=>
  string(1) "e"
  [1]=>
  string(1) "a"
  [4]=>
  string(1) "d"
  [2]=>
  string(1) "b"
}
