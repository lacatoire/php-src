--TEST--
symlink() under open_basedir refuses a ".." that follows a missing component
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$base = __DIR__ . '/symlink_open_basedir_missing_component';
mkdir($base . '/inside', 0777, true);
file_put_contents($base . '/secret', 'SECRET');
chdir($base . '/inside');
ini_set('open_basedir', $base . '/inside');

var_dump(symlink('nonexist/../secret', $base . '/inside/l1'));
var_dump(symlink('inside/../../secret', $base . '/inside/l2'));
var_dump(symlink('sub/./file', $base . '/inside/l3'));
var_dump(symlink($base . '/inside/missing/../ok', $base . '/inside/l4'));
var_dump(file_exists($base . '/inside/l1'));
?>
--CLEAN--
<?php
$base = __DIR__ . '/symlink_open_basedir_missing_component';
foreach (['l1', 'l2', 'l3', 'l4'] as $name) {
    @unlink($base . '/inside/' . $name);
}
@rmdir($base . '/inside');
@unlink($base . '/secret');
@rmdir($base);
?>
--EXPECTF--
Warning: symlink(): open_basedir restriction in effect. File(nonexist/../secret) is not within the allowed path(s): (%s) in %s on line %d
bool(false)

Warning: symlink(): open_basedir restriction in effect. File(%s/secret) is not within the allowed path(s): (%s) in %s on line %d
bool(false)
bool(true)

Warning: symlink(): open_basedir restriction in effect. File(%s/inside/missing/../ok) is not within the allowed path(s): (%s) in %s on line %d
bool(false)
bool(false)
