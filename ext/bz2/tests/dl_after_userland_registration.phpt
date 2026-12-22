--TEST--
The stream filter and wrapper of bz2 are available when dl() follows a userland registration
--SKIPIF--
<?php
if (extension_loaded('bz2')) die('skip bz2 is already loaded');
$library = PHP_OS_FAMILY === 'Windows' ? 'php_bz2.dll' : 'bz2.so';
if (!file_exists(ini_get('extension_dir') . DIRECTORY_SEPARATOR . $library)) die('skip bz2 is not built as a shared extension');
?>
--INI--
enable_dl=1
--FILE--
<?php
class Filter extends php_user_filter {}
class Wrapper {}
stream_filter_register('my.filter', 'Filter');
stream_wrapper_register('my', 'Wrapper');

var_dump(dl('bz2'));
var_dump(in_array('bzip2.*', stream_get_filters()));
var_dump(in_array('compress.bzip2', stream_get_wrappers()));
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
