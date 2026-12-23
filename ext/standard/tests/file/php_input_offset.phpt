--TEST--
php://input read at an offset for a PUT request
--SKIPIF--
<?php
include __DIR__ . '/../../../../sapi/cli/tests/skipif.inc';
?>
--FILE--
<?php
include __DIR__ . '/../../../../sapi/cli/tests/php_cli_server.inc';
php_cli_server_start('var_dump(file_get_contents("php://input", false, null, 40000, 5));
$input = fopen("php://input", "r");
fseek($input, 0, SEEK_END);
var_dump(ftell($input));
var_dump(strlen(file_get_contents("php://input")));');
foreach (['POST', 'PUT'] as $method) {
    echo $method, "\n", file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS, false, stream_context_create(['http' => [
        'method' => $method,
        'header' => 'Content-Type: application/octet-stream',
        'content' => str_repeat('0123456789', 10000),
    ]]));
}
?>
--EXPECT--
POST
string(5) "01234"
int(100000)
int(100000)
PUT
string(5) "01234"
int(100000)
int(100000)
