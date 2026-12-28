--TEST--
Phar::interceptFileFuncs(): relative paths when opcache serves the phar:// script
--EXTENSIONS--
opcache
phar
--SKIPIF--
<?php
include __DIR__ . '/../../../sapi/cli/tests/skipif.inc';
?>
--INI--
phar.readonly=0
--FILE--
<?php
include __DIR__ . '/../../../sapi/cli/tests/php_cli_server.inc';

$archive = __DIR__ . '/intercept_relative_path_opcache.phar';
$phar = new Phar($archive);
$phar['data.txt'] = 'from the archive';
$phar['read.php'] = '<?php var_dump(file_get_contents("data.txt"), file_exists("data.txt"), is_file("data.txt"));';
unset($phar);

php_cli_server_start(
    'Phar::interceptFileFuncs(); include ' . var_export("phar://$archive/read.php", true) . ';',
    'index.php',
    [
        '-d', 'zend_extension=' . ini_get('extension_dir') . '/opcache.' . PHP_SHLIB_SUFFIX,
        '-d', 'opcache.enable=1',
        '-d', 'opcache.validate_timestamps=0',
        '-d', 'opcache.file_update_protection=0',
    ]
);
echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS);
echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/intercept_relative_path_opcache.phar');
?>
--EXPECT--
string(16) "from the archive"
bool(true)
bool(true)
string(16) "from the archive"
bool(true)
bool(true)
