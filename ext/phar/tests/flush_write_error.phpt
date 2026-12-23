--TEST--
A failed write of the archive is reported
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--SKIPIF--
<?php
if (!file_exists('/dev/full')) die('skip needs /dev/full');
?>
--FILE--
<?php
foreach (['phar', 'phar.tar', 'phar.zip'] as $extension) {
    $file = __DIR__ . '/flush_write_error.' . $extension;
    $phar = new Phar($file);
    $phar['a.txt'] = 'a';
    unlink($file);
    symlink('/dev/full', $file);
    try {
        @$phar->addFromString('b.txt', 'b');
        echo "no exception\n";
    } catch (Exception $e) {
        echo $e->getMessage(), "\n";
    }
    unlink($file);
}
?>
--EXPECTF--
unable to write new phar "%s"
unable to write new phar "%s"
unable to write new phar "%s"
