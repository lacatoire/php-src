--TEST--
The server variables are in INPUT_SERVER
--EXTENSIONS--
filter
--SKIPIF--
<?php
include "skipif.inc";
?>
--FILE--
<?php
include "php_cli_server.inc";
php_cli_server_start('
foreach (["REQUEST_METHOD", "REQUEST_URI", "REMOTE_ADDR", "SCRIPT_NAME", "SERVER_PORT", "HTTP_HOST"] as $name) {
    echo $name, ": ";
    var_dump(filter_input(INPUT_SERVER, $name) === $_SERVER[$name]);
}');
echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS);
?>
--EXPECT--
REQUEST_METHOD: bool(true)
REQUEST_URI: bool(true)
REMOTE_ADDR: bool(true)
SCRIPT_NAME: bool(true)
SERVER_PORT: bool(true)
HTTP_HOST: bool(true)
