--TEST--
Writing to a compressed entry of a zip archive
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$file = __DIR__ . '/write_compressed_entry.phar.zip';
$phar = new Phar($file);
$phar['a.txt'] = str_repeat('old ', 5);
$phar['a.txt']->compress(Phar::GZ);
$handle = fopen("phar://$file/a.txt", 'r+');
fwrite($handle, str_repeat('new ', 5));
fclose($handle);
$context = stream_context_create(['phar' => ['compress' => Phar::GZ]]);
file_put_contents("phar://$file/b.txt", str_repeat('new ', 5), 0, $context);
$copy = __DIR__ . '/write_compressed_entry_copy.phar.zip';
copy($file, $copy);
var_dump(file_get_contents("phar://$copy/a.txt"));
var_dump(file_get_contents("phar://$copy/b.txt"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/write_compressed_entry.phar.zip');
@unlink(__DIR__ . '/write_compressed_entry_copy.phar.zip');
?>
--EXPECT--
string(20) "new new new new new "
string(20) "new new new new new "
