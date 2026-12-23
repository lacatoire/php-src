--TEST--
chmod() and metadata changes keep the content of a compressed entry
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/phar_metadata_compressed_entry.phar');
$phar['a.txt'] = 'HELLO';
$phar['a.txt']->compress(Phar::GZ);
$phar['a.txt']->chmod(0644);
var_dump($phar['a.txt']->getContent());

$phar['b.txt'] = 'HELLO';
$phar['b.txt']->compress(Phar::GZ);
$phar['b.txt']->setMetadata('v1');
var_dump($phar['b.txt']->getContent());

$phar['c.txt'] = 'HELLO';
$phar['c.txt']->setMetadata('v1');
$phar['c.txt']->compress(Phar::GZ);
$phar['c.txt']->delMetadata();
var_dump($phar['c.txt']->getContent());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/phar_metadata_compressed_entry.phar');
?>
--EXPECT--
string(5) "HELLO"
string(5) "HELLO"
string(5) "HELLO"
