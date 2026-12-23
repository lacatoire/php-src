--TEST--
A mounted file that changes size
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/mount_changed_size.phar');
$phar['x'] = 'x';
$file = __DIR__ . '/mount_changed_size.txt';
$url = 'phar://' . __DIR__ . '/mount_changed_size.phar/config.txt';
file_put_contents($file, "one\ntwo\n");
Phar::mount($url, $file);
file_put_contents($file, "one\ntwo\nthree\n");
var_dump(file_get_contents($url));
file_put_contents($file, "one\n");
$handle = fopen($url, 'r');
var_dump(fgets($handle), fgets($handle), feof($handle));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/mount_changed_size.phar');
@unlink(__DIR__ . '/mount_changed_size.txt');
?>
--EXPECT--
string(14) "one
two
three
"
string(4) "one
"
bool(false)
bool(true)
