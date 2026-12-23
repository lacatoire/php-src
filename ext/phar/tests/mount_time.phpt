--TEST--
filemtime() of a mounted file
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/mount_time.phar');
$phar['index.php'] = '';
file_put_contents(__DIR__ . '/mount_time.txt', 'x');
touch(__DIR__ . '/mount_time.txt', 1600000000);
Phar::mount('phar://' . __DIR__ . '/mount_time.phar/config.txt', __DIR__ . '/mount_time.txt');
var_dump(filemtime('phar://' . __DIR__ . '/mount_time.phar/config.txt'));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/mount_time.phar');
@unlink(__DIR__ . '/mount_time.txt');
?>
--EXPECT--
int(1600000000)
