--TEST--
array_shift() keeps by-reference foreach iterators of a packed array in place
--FILE--
<?php
$a = [10, 11, 12, 13, 14];
unset($a[2]);
foreach ($a as &$v) {
    echo $v, ' ';
    if ($v === 11) array_shift($a);
}
unset($v);
echo "\n";

$b = [10, 11, 12];
foreach ($b as &$w) {
    echo $w, ' ';
    if ($w === 12) {
        array_shift($b);
        $b[] = 13;
        $b[] = 14;
    }
}
unset($w);
echo "\n";
?>
--EXPECT--
10 11 13 14 
10 11 12 13 14 
