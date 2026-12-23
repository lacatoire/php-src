--TEST--
Data written to a phar entry after a flush
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
foreach (['phar', 'phar.tar', 'phar.zip'] as $extension) {
    $file = __DIR__ . '/write_after_flush.' . $extension;
    $phar = new Phar($file);
    $phar['a.txt'] = '';
    $phar['b.txt'] = str_repeat('B', 20);
    $handle = fopen("phar://$file/a.txt", 'w');
    fwrite($handle, 'first,');
    fflush($handle);
    fwrite($handle, 'second,');
    $phar['c.txt'] = 'another entry';
    fwrite($handle, 'third');
    fclose($handle);
    var_dump(file_get_contents("phar://$file/a.txt"));
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/write_after_flush.phar');
@unlink(__DIR__ . '/write_after_flush.phar.tar');
@unlink(__DIR__ . '/write_after_flush.phar.zip');
?>
--EXPECT--
string(18) "first,second,third"
string(18) "first,second,third"
string(18) "first,second,third"
