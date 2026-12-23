--TEST--
Relative paths starting with "./" in a phar
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/relative_include_parent.phar');
foreach (['config.php', 'sconfig.php', 'sx.php', 's/x.php'] as $name) {
    $phar[$name] = "<?php return '$name';";
}
$phar['s/run.php'] = '<?php
var_dump(include "./x.php");
var_dump(include "./../config.php");
var_dump(include "./.././s/x.php");';
include 'phar://' . __DIR__ . '/relative_include_parent.phar/s/run.php';
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/relative_include_parent.phar');
?>
--EXPECT--
string(7) "s/x.php"
string(10) "config.php"
string(7) "s/x.php"
