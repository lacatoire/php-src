--TEST--
rename() of a phar entry that is open for writing
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$url = 'phar://' . __DIR__ . '/rename_open_source.phar';
$handle = fopen("$url/x", 'w');
fwrite($handle, 'data');
var_dump(rename("$url/x", "$url/y"));
fclose($handle);
copy(__DIR__ . '/rename_open_source.phar', __DIR__ . '/rename_open_source-copy.phar');
$phar = new Phar(__DIR__ . '/rename_open_source-copy.phar');
var_dump(isset($phar['x']), $phar['y']->getContent());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/rename_open_source.phar');
@unlink(__DIR__ . '/rename_open_source-copy.phar');
?>
--EXPECT--
bool(true)
bool(false)
string(4) "data"
