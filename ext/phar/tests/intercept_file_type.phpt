--TEST--
is_dir() and is_executable() on an intercepted regular file
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/intercept_file_type.phar');
$phar['cache'] = 'a regular file';
$phar['lib/a.php'] = '';
$phar['bin/run.php'] = <<<'CODE'
<?php
Phar::interceptFileFuncs();
var_dump(filetype('./cache'), is_file('./cache'), is_dir('./cache'), is_executable('./cache'));
var_dump(file_exists('./cache'), is_dir('./lib'), is_file('./lib'), file_exists('./lib'));
CODE;
include 'phar://' . __DIR__ . '/intercept_file_type.phar/bin/run.php';
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/intercept_file_type.phar');
?>
--EXPECT--
string(4) "file"
bool(false)
bool(false)
bool(false)
bool(true)
bool(true)
bool(false)
bool(true)
