--TEST--
Collator sort functions keep equal elements in their original order
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');

$array = [];
for ($i = 1; $i <= 40; $i++) {
    $array["k$i"] = $i % 2 ? 'x' : 'y';
}

$sorted = $array;
$collator->asort($sorted);
echo implode(' ', array_keys($sorted)), "\n";

$sorted = $array;
$collator->asort($sorted, Collator::SORT_STRING);
echo implode(' ', array_keys($sorted)), "\n";

/* At primary strength these all compare equal. */
$collator->setStrength(Collator::PRIMARY);
$values = [];
for ($i = 0; $i < 20; $i++) {
    array_push($values, 'a', 'A', 'á');
}
$sorted = $values;
$collator->sortWithSortKeys($sorted);
var_dump($sorted === $values);
?>
--EXPECT--
k1 k3 k5 k7 k9 k11 k13 k15 k17 k19 k21 k23 k25 k27 k29 k31 k33 k35 k37 k39 k2 k4 k6 k8 k10 k12 k14 k16 k18 k20 k22 k24 k26 k28 k30 k32 k34 k36 k38 k40
k1 k3 k5 k7 k9 k11 k13 k15 k17 k19 k21 k23 k25 k27 k29 k31 k33 k35 k37 k39 k2 k4 k6 k8 k10 k12 k14 k16 k18 k20 k22 k24 k26 k28 k30 k32 k34 k36 k38 k40
bool(true)
