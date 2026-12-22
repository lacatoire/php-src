--TEST--
copy() does not overflow the stack next to the limit
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (ini_get('zend.max_allowed_stack_size') === false) die('skip no stack limit support');
?>
--FILE--
<?php
function walk() {
    copy('/dev/null', __DIR__ . '/copy_stack_usage.tmp');
    array_map('walk', [1]);
}
try {
    walk();
} catch (Error $e) {
    echo strtok($e->getMessage(), ' '), "\n";
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/copy_stack_usage.tmp');
?>
--EXPECT--
Maximum
