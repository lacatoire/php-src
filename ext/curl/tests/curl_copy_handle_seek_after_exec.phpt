--TEST--
curl_copy_handle() of a handle that already posted a CURLFile keeps the original executable
--EXTENSIONS--
curl
--FILE--
<?php
include 'server.inc';
$host = curl_cli_server_start();

$filename = __DIR__ . '/curl_copy_handle_seek_after_exec.txt';
file_put_contents($filename, str_repeat('a', 100000));

$ch = curl_init("{$host}/get.php?test=file");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => 1,
    CURLOPT_POST => 1,
    CURLOPT_FORBID_REUSE => 1,
    CURLOPT_POSTFIELDS => ['file' => new CURLFile($filename)],
]);
var_dump(curl_exec($ch));
$copy = curl_copy_handle($ch);
var_dump(curl_exec($ch));
echo curl_error($ch), "\n";
?>
--EXPECTF--
string(%d) "curl_copy_handle_seek_after_exec.txt|application/octet-stream|100000"
string(%d) "curl_copy_handle_seek_after_exec.txt|application/octet-stream|100000"
--CLEAN--
<?php
@unlink(__DIR__ . '/curl_copy_handle_seek_after_exec.txt');
?>
