--TEST--
filesize() of an ftp:// file of more than 2 GB
--SKIPIF--
<?php
if (PHP_INT_SIZE !== 8) die('skip 64-bit only');
?>
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
$client = stream_socket_accept($socket);
fwrite($client, "220 a\r\n331 b\r\n230 c\r\n550 d\r\n200 e\r\n213 3000000000\r\n500 f\r\n");
stream_get_contents($client);
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
var_dump(filesize('ftp://' . trim(fgets($pipes[1])) . '/file'));
?>
--EXPECT--
int(3000000000)
