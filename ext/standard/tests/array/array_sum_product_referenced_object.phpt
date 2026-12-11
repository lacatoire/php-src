--TEST--
array_sum() and array_product() handle a referenced object element like a plain one
--EXTENSIONS--
gmp
--FILE--
<?php
$values = [gmp_init(7)];
$copy = $values;
foreach ($values as &$value) {}
unset($value);

var_dump(array_sum($copy));
var_dump(array_sum($values));
var_dump(array_product($copy));
var_dump(array_product($values));
?>
--EXPECT--
int(7)
int(7)
int(7)
int(7)
