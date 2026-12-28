--TEST--
exif_imagetype() on images served over HTTP
--EXTENSIONS--
exif
--INI--
allow_url_fopen=1
--CONFLICTS--
server
--FILE--
<?php
include __DIR__ . '/../../../sapi/cli/tests/php_cli_server.inc';

$avif = var_export(realpath(__DIR__ . '/../../standard/tests/image/test1pix.avif'), true);
php_cli_server_start("\$_SERVER['QUERY_STRING'] === 'avif' ? readfile($avif) : print(\"\\0\\0\\1\\1\\0\");");

var_dump(exif_imagetype('http://' . PHP_CLI_SERVER_ADDRESS . '/?avif') === IMAGETYPE_AVIF);
var_dump(exif_imagetype('http://' . PHP_CLI_SERVER_ADDRESS . '/?wbmp') === IMAGETYPE_WBMP);
?>
--EXPECT--
bool(true)
bool(true)
