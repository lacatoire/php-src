--TEST--
CURLOPT_PROTOCOLS set before the URL survives under open_basedir
--EXTENSIONS--
curl
--INI--
open_basedir=.
--FILE--
<?php
foreach ([false, true] as $urlFirst) {
    $ch = curl_init();
    if ($urlFirst) {
        curl_setopt($ch, CURLOPT_URL, 'ftp://127.0.0.1:1/');
        curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP);
    } else {
        curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP);
        curl_setopt($ch, CURLOPT_URL, 'ftp://127.0.0.1:1/');
    }
    curl_exec($ch);
    var_dump(curl_errno($ch) === CURLE_UNSUPPORTED_PROTOCOL);
}

$ch = curl_init();
var_dump(@curl_setopt($ch, CURLOPT_URL, 'file:///etc/passwd'));
curl_exec($ch);
var_dump(curl_errno($ch) === CURLE_UNSUPPORTED_PROTOCOL);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
