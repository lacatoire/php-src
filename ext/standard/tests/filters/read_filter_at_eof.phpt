--TEST--
A read filter added when the whole stream is in the buffer
--FILE--
<?php
$stream = fopen('data:,header%0Aabcd', 'r');
fgets($stream);
stream_filter_append($stream, 'convert.base64-encode', STREAM_FILTER_READ);
var_dump(stream_get_contents($stream));
?>
--EXPECT--
string(8) "YWJjZA=="
