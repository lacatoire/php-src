--TEST--
Phar::buildFromDirectory() ignores a link to a directory
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip symlinks need privileges on Windows');
?>
--FILE--
<?php
$dir = __DIR__ . '/buildfromdirectory_link';
mkdir("$dir/v1", 0777, true);
file_put_contents("$dir/v1/x.php", 'X');
symlink('v1', "$dir/current");
$archive = new PharData("$dir.tar");
var_dump(array_keys($archive->buildFromDirectory($dir)));
$archive = new PharData("$dir-iterator.tar");
$files = new FilesystemIterator($dir, FilesystemIterator::SKIP_DOTS);
var_dump($archive->buildFromIterator($files, $dir));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/buildfromdirectory_link.tar');
@unlink(__DIR__ . '/buildfromdirectory_link-iterator.tar');
@unlink(__DIR__ . '/buildfromdirectory_link/current');
@unlink(__DIR__ . '/buildfromdirectory_link/v1/x.php');
@rmdir(__DIR__ . '/buildfromdirectory_link/v1');
@rmdir(__DIR__ . '/buildfromdirectory_link/');
?>
--EXPECT--
array(1) {
  [0]=>
  string(8) "v1/x.php"
}
array(0) {
}
