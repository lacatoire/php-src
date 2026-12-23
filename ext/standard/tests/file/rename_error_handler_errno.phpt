--TEST--
rename() to another filesystem with an error handler that changes errno
--EXTENSIONS--
posix
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (posix_geteuid() !== 0) die('skip needs root');
if (!is_writable('/dev/shm') || stat('/dev/shm')['dev'] === stat(sys_get_temp_dir())['dev']) die('skip needs /dev/shm on another filesystem');
?>
--FILE--
<?php
file_put_contents('/dev/shm/rename_errno', 'data');
mkdir('/dev/shm/rename_errno_dir');
chmod('/dev/shm/rename_errno_dir', 0777);
rename('/dev/shm/rename_errno', '/dev/shm/rename_errno_dir/data');
posix_setgid(33);
posix_setuid(33);
set_error_handler(function ($severity, $message) {
    @file_get_contents('/missing');
    return true;
});
$target = sys_get_temp_dir() . '/rename_errno';
var_dump(rename('/dev/shm/rename_errno_dir/data', $target));
var_dump(file_exists('/dev/shm/rename_errno_dir/data'), file_get_contents($target));
unlink($target);
?>
--CLEAN--
<?php
@unlink('/dev/shm/rename_errno_dir/data');
@rmdir('/dev/shm/rename_errno_dir');
?>
--EXPECT--
bool(true)
bool(false)
string(4) "data"
