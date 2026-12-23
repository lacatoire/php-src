--TEST--
posix_mkfifo(), posix_mknod() and posix_pathconf() with a relative path after chdir()
--EXTENSIONS--
posix
--FILE--
<?php
$directory = __DIR__ . '/relative_path_after_chdir';
mkdir($directory);
chdir($directory);
var_dump(posix_mkfifo('fifo', 0600), filetype("$directory/fifo"));
var_dump(posix_mknod('node', POSIX_S_IFREG | 0600), filetype("$directory/node"));
var_dump(posix_pathconf('node', POSIX_PC_NAME_MAX) > 0);
?>
--CLEAN--
<?php
$directory = __DIR__ . '/relative_path_after_chdir';
@unlink("$directory/fifo");
@unlink("$directory/node");
@rmdir($directory);
@unlink('fifo');
@unlink('node');
?>
--EXPECT--
bool(true)
string(4) "fifo"
bool(true)
string(4) "file"
bool(true)
