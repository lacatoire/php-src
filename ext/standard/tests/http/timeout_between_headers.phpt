--TEST--
A timeout between two response headers makes the request fail
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
$client = stream_socket_accept($socket);
fread($client, 8192);
fwrite($client, "HTTP/1.1 200 OK\r\nX-First: 1\r\n");
usleep(1_000_000);
@fwrite($client, "X-Second: 2\r\n\r\nbody");
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'http://' . trim(fgets($pipes[1]));
$context = stream_context_create(['http' => ['timeout' => 0.3]]);
var_dump(file_get_contents($url, false, $context));
?>
--EXPECTF--
Warning: file_get_contents(%S): Failed to open stream: HTTP request failed! in %s on line %d
bool(false)
