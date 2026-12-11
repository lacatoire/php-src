--TEST--
assert() accepts a single unpacked argument
--INI--
zend.assertions=1
assert.exception=1
--FILE--
<?php
$args = [true];
var_dump(assert(...$args));

try {
    $args = [false, 'custom message'];
    assert(...$args);
} catch (AssertionError $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
bool(true)
custom message
