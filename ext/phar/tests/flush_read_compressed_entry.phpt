--TEST--
A compressed entry that was read is kept when the archive is changed
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$file = __DIR__ . '/flush_read_compressed_entry.phar';
$phar = new Phar($file);
$phar['a.txt'] = str_repeat('hello ', 5);
$phar['a.txt']->compress(Phar::GZ);
var_dump($phar['a.txt']->getContent());
$phar['b.txt'] = 'another entry';
copy($file, __DIR__ . '/flush_read_compressed_entry-copy.phar');
var_dump(file_get_contents('phar://' . __DIR__ . '/flush_read_compressed_entry-copy.phar/a.txt'));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/flush_read_compressed_entry.phar');
@unlink(__DIR__ . '/flush_read_compressed_entry-copy.phar');
?>
--EXPECT--
string(30) "hello hello hello hello hello "
string(30) "hello hello hello hello hello "
