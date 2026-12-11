--TEST--
max_input_time does not kill a script when max_execution_time is 0
--INI--
max_execution_time=0
max_input_time=1
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$start = microtime(true);
while (microtime(true) - $start < 2) {}
echo "done\n";
?>
--EXPECT--
done
