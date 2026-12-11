--TEST--
Collator numeric sorting: leading numbers with SORT_NUMERIC, blank strings with SORT_REGULAR
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');

$array = ['10 kg', '9 kg', '1 kg'];
$collator->asort($array, Collator::SORT_NUMERIC);
echo implode(', ', $array), "\n";

$array = ['3', ' ', '-5'];
$collator->sort($array);
var_export($array);
echo "\n";
?>
--EXPECT--
1 kg, 9 kg, 10 kg
array (
  0 => ' ',
  1 => '-5',
  2 => '3',
)
