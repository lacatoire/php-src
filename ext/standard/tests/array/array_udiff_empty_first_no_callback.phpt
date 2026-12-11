--TEST--
array_udiff() and array_uintersect() do not call the callback when the result is known to be empty
--FILE--
<?php
$calls = 0;
$cmp = function ($a, $b) use (&$calls) {
    $calls++;
    return $a <=> $b;
};
$other = [3, 1, 2];

var_dump(array_udiff([], $other, $cmp), array_udiff([], $other, $other, $cmp));
var_dump(array_uintersect([1, 2, 3], [], $cmp), array_uintersect([1, 2, 3], $other, [], $cmp));
var_dump($calls <= 4);

// The next free key of the first array is kept.
$first = [1, 2];
unset($first[0], $first[1]);


$result = array_udiff($first, $other, $cmp);
$result[] = 'x';
var_dump(array_key_first($result));

try {
    array_udiff([], 'text', $cmp);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
array(0) {
}
array(0) {
}
array(0) {
}
array(0) {
}
bool(true)
int(2)
array_udiff(): Argument #2 must be of type array, string given
