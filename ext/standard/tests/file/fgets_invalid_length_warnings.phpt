--TEST--
Stream warnings are still emitted after a ValueError of fgets()
--FILE--
<?php
$handle = fopen('php://memory', 'r+');

try {
    fgets($handle, 0);
} catch (ValueError $e) {
    echo $e->getMessage(), "\n";
}

var_dump(md5_file(__DIR__ . '/fgets_missing'));
?>
--EXPECTF--
fgets(): Argument #2 ($length) must be greater than 0

Warning: md5_file(%S): Failed to open stream: No such file or directory in %s on line %d
bool(false)
