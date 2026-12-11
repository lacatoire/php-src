--TEST--
curl_copy_handle(): lists set on the copy do not collide with option numbers
--EXTENSIONS--
curl
--FILE--
<?php
include 'server.inc';
$host = curl_cli_server_start();

$original = curl_init("{$host}/get.inc");
curl_setopt($original, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($original, CURLOPT_HTTPHEADER, ['A: 1']);
$copy = curl_copy_handle($original);
for ($i = 1; $i <= 5; $i++) {
    curl_setopt($copy, CURLOPT_HTTPHEADER, ["H$i: " . str_repeat('B', 50)]);
}
unset($original);
curl_setopt($copy, CURLOPT_QUOTE, ['x']);
var_dump(is_string(curl_exec($copy)));
?>
--EXPECT--
bool(true)
