--TEST--
A dangling link is not stored in the realpath cache
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$path = __DIR__ . '/realpath_cache_dangling_link';
symlink("$path.target", "$path.link");
@file_put_contents("$path.link/file", 'x');
var_dump(realpath("$path.link"));
mkdir("$path.target");
var_dump(file_put_contents("$path.link/file", 'x'));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/realpath_cache_dangling_link.target/file');
@unlink(__DIR__ . '/realpath_cache_dangling_link.link');
@rmdir(__DIR__ . '/realpath_cache_dangling_link.target');
?>
--EXPECT--
bool(false)
int(1)
