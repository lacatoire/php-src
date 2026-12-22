--TEST--
dl(): an extension whose request startup fails is unregistered
--SKIPIF--
<?php include __DIR__ . "/skip.inc"; ?>
--INI--
enable_dl=1
--ENV--
PHP_DL_TEST_FAIL_REQUEST_STARTUP=1
--FILE--
<?php
var_dump(dl(PHP_OS_FAMILY === 'Windows' ? 'php_dl_test.dll' : 'dl_test.so'));
var_dump(extension_loaded('dl_test'), function_exists('dl_test_test1'), class_exists('DlTest'));
?>
--EXPECTF--
Warning: dl(): Unable to initialize module 'dl_test' in %s on line %d
bool(false)
bool(false)
bool(false)
bool(false)
