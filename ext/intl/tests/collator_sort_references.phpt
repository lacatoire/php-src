--TEST--
Collator sort functions sort array elements that are references
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('fr_FR');

$array = ['zebre', 'Apple', 'été'];
foreach ($array as &$value) {}
unset($value);
$collator->sort($array);
echo implode(', ', $array), "\n";

$array = ['zebre', 'Apple', 'été'];
foreach ($array as &$value) {}
$collator->sort($array);
echo implode(', ', $array), "\n";

$keys = ['zoé', 'Émile', 'adam'];
foreach ($keys as &$key) {}
unset($key);
$collator->sortWithSortKeys($keys);
echo implode(', ', $keys), "\n";
?>
--EXPECT--
Apple, été, zebre
Apple, été, zebre
adam, Émile, zoé
