--TEST--
array_walk_recursive(): the callback does not see the walked arrays as recursive
--FILE--
<?php
$a = [[1]];
array_walk_recursive($a, function () use (&$a) {
    var_dump(json_encode($a), json_last_error_msg());
    var_dump(count($a, COUNT_RECURSIVE));
});

$b = [1];
$b[] = &$b;
try {
    array_walk_recursive($b, function () {});
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
string(5) "[[1]]"
string(8) "No error"
int(2)
Recursion detected
