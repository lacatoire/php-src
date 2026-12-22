--TEST--
The constants of an extension loaded with dl() are not written into the file cache
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
$directory = ini_get('extension_dir');
if (!file_exists("$directory/zlib.so")) die('skip zlib is not built as a shared extension');
if (!file_exists("$directory/opcache.so")) die('skip opcache is not built as a shared extension');
?>
--FILE--
<?php
$directory = __DIR__ . '/file_cache_dl_constant';
mkdir($directory);
file_put_contents("$directory/lib.php", '<?php
$name = "ZLIB_ENCODING_RAW";
var_dump(defined("ZLIB_ENCODING_RAW"), defined($name));
');
file_put_contents("$directory/main.php", '<?php
if (isset($argv[1])) { dl("zlib"); }
require __DIR__ . "/lib.php";
');
$command = escapeshellarg(getenv('TEST_PHP_EXECUTABLE')) . ' -n -d extension_dir=' . escapeshellarg(ini_get('extension_dir'))
    . ' -d zend_extension=opcache -d enable_dl=1 -d opcache.enable_cli=1 -d opcache.file_update_protection=0'
    . ' -d opcache.file_cache=' . escapeshellarg($directory) . ' ' . escapeshellarg("$directory/main.php");
passthru("$command dl");
passthru($command);
?>
--CLEAN--
<?php
passthru('rm -rf ' . escapeshellarg(__DIR__ . '/file_cache_dl_constant'));
?>
--EXPECT--
bool(true)
bool(true)
bool(false)
bool(false)
