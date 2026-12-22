--TEST--
dl(): a failed load keeps the user function of the same name
--SKIPIF--
<?php include __DIR__ . "/skip.inc"; ?>
--INI--
enable_dl=1
--FILE--
<?php
function dl_test_test2() {
    return "user";
}

var_dump(dl(PHP_OS_FAMILY === 'Windows' ? 'php_dl_test.dll' : 'dl_test.so'));
var_dump(dl_test_test2());
var_dump(function_exists('dl_test_test1'), extension_loaded('dl_test'));
?>
--EXPECTF--
Warning: Function registration failed - duplicate name - dl_test_test2 in %s on line %d

Warning: dl_test: Unable to register functions, unable to load in Unknown on line 0
bool(false)
string(4) "user"
bool(false)
bool(false)
