--TEST--
chdir() fails with the errno of the failure for a file and for a directory without search permission
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (function_exists('posix_geteuid') && posix_geteuid() === 0) die('skip cannot run as root');
?>
--FILE--
<?php
$base = __DIR__ . '/chdir_not_enterable';
mkdir($base);
touch($base . '/file');
mkdir($base . '/noexec');
chmod($base . '/noexec', 0600);

var_dump(chdir($base . '/file'));
var_dump(chdir($base . '/noexec'));
?>
--CLEAN--
<?php
$base = __DIR__ . '/chdir_not_enterable';
@chmod($base . '/noexec', 0700);
@rmdir($base . '/noexec');
@unlink($base . '/file');
@rmdir($base);
?>
--EXPECTF--
Warning: chdir(): Not a directory (errno 20) in %s on line %d
bool(false)

Warning: chdir(): Permission denied (errno 13) in %s on line %d
bool(false)
