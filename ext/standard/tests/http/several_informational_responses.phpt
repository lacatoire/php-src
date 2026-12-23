--TEST--
Several informational responses are skipped
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
foreach (["HTTP/1.1 200 OK\r\nContent-Length: 5\r\n\r\nhello", ''] as $final) {
    $client = stream_socket_accept($socket);
    fread($client, 8192);
    fwrite($client, "HTTP/1.1 100 Continue\r\n\r\nHTTP/1.1 103 Early Hints\r\nLink: </a.css>\r\n\r\n$final");
    fclose($client);
}
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'http://' . trim(fgets($pipes[1]));
var_dump(file_get_contents($url));
var_dump(@file_get_contents($url));
?>
--EXPECT--
string(5) "hello"
bool(false)
