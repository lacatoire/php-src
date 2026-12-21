--TEST--
array_unique() and array_intersect(): an error handler keeping the argument does not see it modified
--FILE--
<?php
function rows(string $x) {
    return ['k1' => $x, 'b' => [1], 'c' => 'y', 'd' => 'z'];
}

$kept = null;
$n = 0;
set_error_handler(function () use (&$kept, &$n) {
    if (++$n == 3) {
        $kept = debug_backtrace()[1]['args'][0];
    }
    return true;
});

$result = array_intersect(rows('x'), ['x']);
var_dump(array_keys($result), array_keys($kept));

$n = 0;
$kept = null;
function more() {
    return ['a' => 'x', 'b' => [1], 'c' => 'X', 'd' => 'x', 'e' => 'y'];
}
$result = array_unique(more(), SORT_STRING | SORT_FLAG_CASE);
var_dump(array_keys($result), array_keys($kept));
?>
--EXPECT--
array(1) {
  [0]=>
  string(2) "k1"
}
array(4) {
  [0]=>
  string(2) "k1"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "c"
  [3]=>
  string(1) "d"
}
array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "e"
}
array(5) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "c"
  [3]=>
  string(1) "d"
  [4]=>
  string(1) "e"
}
