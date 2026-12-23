--TEST--
rename() over a phar entry that is in use
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/rename_open_target.phar');
$url = 'phar://' . __DIR__ . '/rename_open_target.phar';
$phar['x'] = 'xxxx';
$phar['y'] = 'yyyy';
$handle = fopen("$url/y", 'r');
var_dump(rename("$url/x", "$url/y"));
var_dump(fread($handle, 4));
fclose($handle);
$info = $phar['y'];
var_dump(rename("$url/x", "$url/y"));
var_dump($info->getContent());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/rename_open_target.phar');
?>
--EXPECTF--
Warning: rename(): phar error: cannot rename "%s" to "%s", destination has open file pointers in %s on line %d
bool(false)
string(4) "yyyy"
bool(true)
string(4) "xxxx"
