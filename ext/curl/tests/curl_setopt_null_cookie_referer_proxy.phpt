--TEST--
curl_setopt(): null restores the default of CURLOPT_COOKIE, CURLOPT_REFERER and CURLOPT_PROXY
--EXTENSIONS--
curl
--FILE--
<?php
include 'server.inc';
$host = curl_cli_server_start();

$ch = curl_init("{$host}/get.inc");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLINFO_HEADER_OUT => true,
    CURLOPT_COOKIE => 'foo=bar',
    CURLOPT_REFERER => 'http://example.com/',
    CURLOPT_PROXY => '',
]);
curl_setopt($ch, CURLOPT_COOKIE, null);
curl_setopt($ch, CURLOPT_REFERER, null);
curl_exec($ch);
var_dump(preg_match('/^(Cookie|Referer):/mi', curl_getinfo($ch, CURLINFO_HEADER_OUT)));

/* The proxy of the environment is used again */
putenv('http_proxy=http://127.0.0.1:1');
putenv('no_proxy');
curl_setopt($ch, CURLOPT_PROXY, null);
var_dump(curl_exec($ch), curl_errno($ch) === CURLE_COULDNT_CONNECT);
?>
--EXPECT--
int(0)
bool(false)
bool(true)
