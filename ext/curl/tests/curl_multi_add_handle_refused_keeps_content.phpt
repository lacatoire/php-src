--TEST--
curl_multi_add_handle(): a refused add keeps the content of the finished transfer
--EXTENSIONS--
curl
--FILE--
<?php
$file = __DIR__ . '/curl_multi_add_handle_refused_keeps_content.txt';
file_put_contents($file, 'abc');

$ch = curl_init('file://' . $file);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$mh = curl_multi_init();
curl_multi_add_handle($mh, $ch);
do {
    curl_multi_exec($mh, $running);
} while ($running);

var_dump(curl_multi_getcontent($ch));
var_dump(curl_multi_add_handle($mh, $ch) === CURLM_ADDED_ALREADY);
var_dump(curl_multi_getcontent($ch));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/curl_multi_add_handle_refused_keeps_content.txt');
?>
--EXPECT--
string(3) "abc"
bool(true)
string(3) "abc"
