--TEST--
A relative include does not use an archive whose name is a prefix
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$tool = new Phar(__DIR__ . '/last_archive_prefix.phar');
$tool['src/lib.php'] = '<?php return "tool";';
$plugin = new Phar(__DIR__ . '/last_archive_prefix.phar.tar', 0, 'plugin.phar');
$plugin['src/lib.php'] = '<?php return "plugin";';
$plugin['src/run.php'] = '<?php
var_dump(include "./lib.php");
file_exists("phar://" . ' . var_export(__DIR__ . '/last_archive_prefix.phar', true) . ' . "/lib.php");
var_dump(include "./lib.php");';
include 'phar://' . __DIR__ . '/last_archive_prefix.phar.tar/src/run.php';
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/last_archive_prefix.phar');
@unlink(__DIR__ . '/last_archive_prefix.phar.tar');
?>
--EXPECT--
string(6) "plugin"
string(6) "plugin"
