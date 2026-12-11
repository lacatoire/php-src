--TEST--
array_splice() keeps the position of a by-reference foreach
--FILE--
<?php
function walk(array $a, int $at, Closure $do): void {
    $done = false;
    foreach ($a as &$v) {
        echo $v, ' ';
        if (!$done && $v === $at) {
            $done = true;
            $do($a);
        }
    }
    echo "\n";
}

walk(range(0, 9), 3, function (&$a) { array_splice($a, 0, 0, ['X']); });
walk(range(0, 5), 3, function (&$a) { array_splice($a, 0, 2); });
walk(range(0, 5), 3, function (&$a) { $removed = array_splice($a, 0, 2); });
walk(range(0, 7), 3, function (&$a) { unset($a[4]); array_splice($a, 0, 1); });
walk([0, 1, 2, 3], 1, function (&$a) { array_splice($a, 1, PHP_INT_MAX); });
?>
--EXPECT--
0 1 2 3 4 5 6 7 8 9 
0 1 2 3 4 5 
0 1 2 3 4 5 
0 1 2 3 5 6 7 
0 1 
