--TEST--
disk_free_space(), disk_total_space(): warning when the path cannot be resolved
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
foreach (['disk_free_space', 'disk_total_space'] as $function) {
    var_dump($function(__FILE__ . '/missing'));
    var_dump($function(''));
}
?>
--EXPECTF--
Warning: disk_free_space(): No such file or directory in %s on line %d
bool(false)

Warning: disk_free_space(): No such file or directory in %s on line %d
bool(false)

Warning: disk_total_space(): No such file or directory in %s on line %d
bool(false)

Warning: disk_total_space(): No such file or directory in %s on line %d
bool(false)
