--TEST--
socket_connect(): the error code of a failed host lookup is the one of the lookup
--EXTENSIONS--
sockets
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
var_dump(@socket_connect($socket, 'a..test', 80));
var_dump(socket_last_error($socket) < -10000);
?>
--EXPECT--
bool(false)
bool(true)
