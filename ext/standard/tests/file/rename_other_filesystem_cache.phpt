--TEST--
The realpath cache is cleared after a rename to another filesystem
--SKIPIF--
<?php
if (!is_writable('/dev/shm') || stat('/dev/shm')['dev'] === stat(__DIR__)['dev']) die('skip needs /dev/shm on another filesystem');
?>
--FILE--
<?php
$file = __DIR__ . '/rename_other_filesystem_cache';
file_put_contents("$file.data", 'precious');
symlink("$file.data", "$file.link");
rename("$file.link", '/dev/shm/rename_other_filesystem_cache.moved');
var_dump(realpath("$file.link"));
file_put_contents("$file.link", 'new file');
var_dump(file_get_contents("$file.data"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/rename_other_filesystem_cache.data');
@unlink(__DIR__ . '/rename_other_filesystem_cache.link');
@unlink('/dev/shm/rename_other_filesystem_cache.moved');
?>
--EXPECT--
bool(false)
string(8) "precious"
