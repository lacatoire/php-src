--TEST--
Intercepted functions do not ignore the first character of a name
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/intercept_first_character.phar');
$phar['config.php'] = 'x';
$phar['env/a.txt'] = 'x';
$phar['run.php'] = <<<'CODE'
<?php
Phar::interceptFileFuncs();
var_dump(file_exists('_config.php'));
var_dump(file_exists('.env'));
var_dump(file_exists('config.php'));
CODE;
include 'phar://' . __DIR__ . '/intercept_first_character.phar/run.php';
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/intercept_first_character.phar');
?>
--EXPECT--
bool(false)
bool(false)
bool(true)
