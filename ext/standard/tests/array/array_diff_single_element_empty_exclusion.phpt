--TEST--
array_diff(): a one-element array is not converted when there is nothing to compare it with
--FILE--
<?php
enum S { case A; case B; }
foreach ([[S::A], [S::A, S::B]] as $values) {
    try {
        var_dump(count(array_diff($values, [])));
    } catch (Error $e) {
        echo $e->getMessage(), "\n";
    }
}
try {
    array_diff([S::A], [], 1);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(array_diff([S::A], [S::B]));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
var_dump(array_diff([1], [], [1]));
?>
--EXPECT--
int(1)
int(2)
array_diff(): Argument #3 must be of type array, int given
Object of class S could not be converted to string
array(0) {
}
