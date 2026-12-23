--TEST--
copy() between an entry and its copy made by Phar
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$source = new Phar(__DIR__ . '/phar_copy_inode-source.phar');
$source['a.php'] = 'default';
copy(__DIR__ . '/phar_copy_inode-source.phar', __DIR__ . '/phar_copy_inode.phar');
$phar = new Phar(__DIR__ . '/phar_copy_inode.phar');
$phar->copy('a.php', 'b.php');
$url = 'phar://' . __DIR__ . '/phar_copy_inode.phar';
file_put_contents("$url/b.php", 'modified');
var_dump(copy("$url/a.php", "$url/b.php"));
var_dump(file_get_contents("$url/b.php"));

$phar->convertToExecutable(Phar::TAR);
$tar = 'phar://' . __DIR__ . '/phar_copy_inode.phar.tar';
file_put_contents("$tar/b.php", 'modified');
var_dump(copy("$url/b.php", "$tar/b.php"));
var_dump(file_get_contents("$tar/b.php"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/phar_copy_inode.phar');
@unlink(__DIR__ . '/phar_copy_inode-source.phar');
@unlink(__DIR__ . '/phar_copy_inode.phar.tar');
?>
--EXPECT--
bool(true)
string(7) "default"
bool(true)
string(7) "default"
