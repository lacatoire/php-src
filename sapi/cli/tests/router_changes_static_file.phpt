--TEST--
Content-Length of a static file changed by the router script
--SKIPIF--
<?php
include "skipif.inc";
?>
--FILE--
<?php
include "php_cli_server.inc";
$server = php_cli_server_start('
file_put_contents(__DIR__ . "/app.css", str_repeat("N", (int) $_GET["size"]));
return false;');
foreach ([30, 4] as $size) {
    file_put_contents("{$server->docRoot}/app.css", str_repeat('O', 10));
    $socket = fsockopen(PHP_CLI_SERVER_HOSTNAME, PHP_CLI_SERVER_PORT);
    fwrite($socket, "GET /app.css?size=$size HTTP/1.0\r\n\r\n");
    [$headers, $body] = explode("\r\n\r\n", stream_get_contents($socket));
    preg_match('/Content-Length: \d+/', $headers, $match);
    echo $match[0], ', body: ', strlen($body), "\n";
}
unlink("{$server->docRoot}/app.css");
?>
--EXPECT--
Content-Length: 30, body: 30
Content-Length: 4, body: 4
