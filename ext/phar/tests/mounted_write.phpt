--TEST--
A mounted file cannot be opened for writing
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/mounted_write.phar');
$phar['x'] = 'x';
file_put_contents(__DIR__ . '/mounted_write.txt', 'old');
$url = 'phar://' . __DIR__ . '/mounted_write.phar/config.txt';
Phar::mount($url, __DIR__ . '/mounted_write.txt');
var_dump(file_put_contents($url, 'new'));
try {
    $phar['config.txt'] = 'new';
} catch (Exception $e) {
    echo $e->getMessage(), "\n";
}
var_dump(file_get_contents($url));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/mounted_write.phar');
@unlink(__DIR__ . '/mounted_write.txt');
?>
--EXPECTF--
Warning: file_put_contents(%S): Failed to open stream: phar error: file "config.txt" in phar "%s" cannot be opened for writing, it is mounted in %s on line %d
bool(false)
%Sfile "config.txt" in phar "%s" cannot be opened for writing, it is mounted%S
string(3) "old"
