--TEST--
Copy of an http:// stream to a file in append mode
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
$client = stream_socket_accept($socket);
fread($client, 8192);
fwrite($client, "HTTP/1.1 200 OK\r\nConnection: close\r\n\r\n");
usleep(100_000);
@fwrite($client, str_repeat('x', 3_000_000));
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'http://' . trim(fgets($pipes[1]));
$file = __DIR__ . '/file_put_contents_append_socket.log';
var_dump(file_put_contents($file, fopen($url, 'r'), FILE_APPEND));
var_dump(filesize($file));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/file_put_contents_append_socket.log');
?>
--EXPECT--
int(3000000)
int(3000000)
