--TEST--
exec() stops when the memory limit is reached
--INI--
memory_limit=16M
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip needs seq');
if (getenv('USE_ZEND_ALLOC') === '0') die('skip needs the Zend memory manager');
?>
--FILE--
<?php
register_shutdown_function(function () {
    echo "shutdown function\n";
});
exec('seq 1 2000000 2>/dev/null', $output);
?>
--EXPECTF--
Fatal error: Allowed memory size of 16777216 bytes exhausted%s(tried to allocate %d bytes) in %s on line %d
%Ashutdown function
