--TEST--
get_headers() with numeric header names
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
$client = stream_socket_accept($socket);
fread($client, 1024);
fwrite($client, "HTTP/1.1 200 OK\r\n5: a\r\n5: b\r\n0: c\r\nConnection: close\r\n\r\n");
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'http://' . trim(fgets($pipes[1]));
echo json_encode(get_headers($url, true)), "\n";
?>
--EXPECT--
{"0":["HTTP\/1.1 200 OK","c"],"5":["a","b"],"Connection":"close"}
