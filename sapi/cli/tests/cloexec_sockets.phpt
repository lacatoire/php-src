--TEST--
The sockets of the server are not inherited by child processes
--SKIPIF--
<?php
include "skipif.inc";
if (PHP_OS_FAMILY !== 'Linux' || !is_dir('/proc/self/fd')) die('skip needs /proc');
?>
--FILE--
<?php
include "php_cli_server.inc";
php_cli_server_start('passthru("ls -l /proc/self/fd | grep -c socket:");');
echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS);
?>
--EXPECT--
0
