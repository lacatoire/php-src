--TEST--
error_reporting after a fatal error during the connection
--EXTENSIONS--
soap
--FILE--
<?php
set_error_handler(function (int $level, string $message): bool {
    @trigger_error($message, E_USER_ERROR);
    return true;
});
$client = new SoapClient(null, ['location' => 'http://127.0.0.1:1/', 'uri' => 'test']);
$before = error_reporting();
try {
    $client->test();
} catch (SoapFault $fault) {
    echo $fault->getMessage(), "\n";
}
restore_error_handler();
var_dump(error_reporting() === $before);
?>
--EXPECTF--
SoapClient::__doRequest(): %s
bool(true)
