--TEST--
A bailout in an intl constructor does not leave intl.use_exceptions forced on for later requests
--EXTENSIONS--
intl
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
include __DIR__ . '/../../../sapi/cli/tests/php_cli_server.inc';
$code = <<<'PHP'
if ($_SERVER['REQUEST_URI'] === '/boom') {
    set_time_limit(1);
    set_error_handler(function () { while (true) {} });
    new Collator(null);
}
var_dump(collator_create(str_repeat('a', 200)));
PHP;
php_cli_server_start($code, 'index.php');

function request(string $path): string
{
    $fp = php_cli_server_connect();
    fwrite($fp, "GET $path HTTP/1.1\r\nHost: " . PHP_CLI_SERVER_ADDRESS . "\r\nConnection: close\r\n\r\n");
    $response = stream_get_contents($fp);
    fclose($fp);
    return substr($response, strpos($response, "\r\n\r\n") + 4);
}

echo trim(request('/ok')), "\n";
request('/boom');
echo trim(request('/ok')), "\n";
?>
--EXPECT--
NULL
NULL
