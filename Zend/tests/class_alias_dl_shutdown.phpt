--TEST--
An alias of an internal class made after dl() does not outlive its name at shutdown
--SKIPIF--
<?php
if (!function_exists('dl') || !(bool) ini_get('enable_dl')) die('skip dl() not available');
$extension = PHP_SHLIB_SUFFIX === 'dll' ? 'php_zend_test.dll' : 'zend_test.' . PHP_SHLIB_SUFFIX;
if (!file_exists(ini_get('extension_dir') . '/' . $extension)) die('skip zend_test shared extension not found');
if (extension_loaded('zend_test')) die('skip zend_test is already loaded');
?>
--FILE--
<?php
dl(PHP_SHLIB_SUFFIX === 'dll' ? 'php_zend_test.dll' : 'zend_test.' . PHP_SHLIB_SUFFIX);
var_dump(class_alias('stdClass', 'MyAlias'));
var_dump(new MyAlias instanceof stdClass);
?>
--EXPECT--
bool(true)
bool(true)
