--TEST--
A mounted directory does not match a path that only starts with its name
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$dir = __DIR__ . '/mount_prefix';
mkdir("$dir-data");
mkdir("$dir-other");
file_put_contents("$dir-data/file", 'data');
file_put_contents("$dir-other/file", 'other');
$phar = new Phar("$dir.phar");
$phar['index.php'] = '';
Phar::mount("phar://$dir.phar/cfg", "$dir-data");
Phar::mount("phar://$dir.phar/cfg-old", "$dir-other");
var_dump(file_get_contents("phar://$dir.phar/cfg-old/file"));
var_dump(file_get_contents("phar://$dir.phar/cfg/file"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/mount_prefix.phar');
@unlink(__DIR__ . '/mount_prefix-data/file');
@unlink(__DIR__ . '/mount_prefix-other/file');
@rmdir(__DIR__ . '/mount_prefix-data');
@rmdir(__DIR__ . '/mount_prefix-other');
?>
--EXPECT--
string(5) "other"
string(4) "data"
