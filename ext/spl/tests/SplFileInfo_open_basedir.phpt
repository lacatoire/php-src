--TEST--
SplFileInfo::getLinkTarget() and getRealPath() respect open_basedir
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip symlinks need privileges on Windows');
?>
--FILE--
<?php
$dir = __DIR__ . '/SplFileInfo_open_basedir';
mkdir($dir);
symlink(__FILE__, "$dir.link");
symlink(__FILE__, "$dir/link");
ini_set('open_basedir', $dir);
var_dump((new SplFileInfo("$dir.link"))->getLinkTarget());
var_dump((new SplFileInfo(__FILE__))->getRealPath());
var_dump((new SplFileInfo("$dir/link"))->getRealPath());
var_dump((new SplFileInfo($dir))->getRealPath() === realpath($dir));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/SplFileInfo_open_basedir/link');
@rmdir(__DIR__ . '/SplFileInfo_open_basedir');
@unlink(__DIR__ . '/SplFileInfo_open_basedir.link');
?>
--EXPECTF--
Warning: SplFileInfo::getLinkTarget(): open_basedir restriction in effect. File(%s) is not within the allowed path(s): (%s) in %s on line %d
bool(false)

Warning: SplFileInfo::getRealPath(): open_basedir restriction in effect. File(%s) is not within the allowed path(s): (%s) in %s on line %d
bool(false)

Warning: SplFileInfo::getRealPath(): open_basedir restriction in effect. File(%s) is not within the allowed path(s): (%s) in %s on line %d
bool(false)
bool(true)
