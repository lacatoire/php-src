--TEST--
The inode numbers of the entries of a phar are not cut to 16 bits
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/inode_collision.phar');
$phar->startBuffering();
for ($i = 0; $i < 1000; $i++) {
    $phar["cache/$i.php"] = '';
}
$phar->stopBuffering();
copy(__DIR__ . '/inode_collision.phar', __DIR__ . '/inode_collision-copy.phar');
$inodes = [];
for ($i = 0; $i < 1000; $i++) {
    $inodes[] = fileinode('phar://' . __DIR__ . '/inode_collision-copy.phar/cache/' . $i . '.php');
}
var_dump(max($inodes) > 0xffff);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/inode_collision.phar');
@unlink(__DIR__ . '/inode_collision-copy.phar');
?>
--EXPECT--
bool(true)
