--TEST--
Collator::sort(): distinct integer strings beyond PHP_INT_MAX are ordered
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');

$array = ["100000000000000000003", "100000000000000000001", "100000000000000000002"];
$collator->sort($array);
echo implode(', ', $array), "\n";

$array = ["1.0", "1.00", "1"];
$collator->sort($array);
echo implode(', ', $array), "\n";
?>
--EXPECT--
100000000000000000001, 100000000000000000002, 100000000000000000003
1.0, 1.00, 1
