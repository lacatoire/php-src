--TEST--
bzdecompress(): truncated input is reported as an error
--EXTENSIONS--
bz2
--FILE--
<?php
$compressed = bzcompress('hello');
var_dump(bzdecompress(substr($compressed, 0, 20)));
var_dump(bzdecompress('BZh9'));
var_dump(bzdecompress($compressed));

$data = random_bytes(10000);
$compressed = bzcompress($data, 1);
var_dump(bzdecompress(substr($compressed, 0, intdiv(strlen($compressed), 2))));
var_dump(bzdecompress($compressed) === $data);
?>
--EXPECT--
int(-7)
int(-7)
string(5) "hello"
int(-7)
bool(true)
