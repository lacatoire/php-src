--TEST--
A 307 after a 302 does not restore the original method
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "\n";
$replies = ["302 Found\r\nLocation: /y", "307 Temporary Redirect\r\nLocation: /z", "200 OK"];
foreach ($replies as $reply) {
    $client = stream_socket_accept($socket, 10);
    [$headers, $body] = explode("\r\n\r\n", fread($client, 8192), 2);
    echo strtok($headers, "\r"), " | body: $body\n";
    fwrite($client, "HTTP/1.1 $reply\r\nContent-Length: 0\r\nConnection: close\r\n\r\n");
    fclose($client);
}
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'http://' . trim(fgets($pipes[1])) . '/a';

$context = stream_context_create(['http' => [
    'method' => 'POST',
    'header' => 'Content-Type: text/plain',
    'content' => 'pay=1',
]]);
file_get_contents($url, false, $context);
echo stream_get_contents($pipes[1]);
?>
--EXPECT--
POST /a HTTP/1.1 | body: pay=1
GET /y HTTP/1.1 | body: 
GET /z HTTP/1.1 | body: 
