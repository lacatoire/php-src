--TEST--
sscanf() with a set made of two dashes
--FILE--
<?php
var_dump(sscanf('--x', '%[--]'));
var_dump(sscanf('x--', '%[^--]'));
?>
--EXPECT--
array(1) {
  [0]=>
  string(2) "--"
}
array(1) {
  [0]=>
  string(1) "x"
}
