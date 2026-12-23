--TEST--
ftok() with a relative path after chdir()
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!function_exists('ftok')) die('skip ftok() is not available');
?>
--FILE--
<?php
$directory = __DIR__ . '/ftok_relative_path';
mkdir($directory);
chdir($directory);
touch('file');
var_dump(ftok('file', 'a') === ftok("$directory/file", 'a'));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/ftok_relative_path/file');
@rmdir(__DIR__ . '/ftok_relative_path');
?>
--EXPECT--
bool(true)
