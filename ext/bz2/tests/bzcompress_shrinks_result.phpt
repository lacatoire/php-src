--TEST--
bzcompress(): the result does not keep the worst-case buffer allocated
--EXTENSIONS--
bz2
--FILE--
<?php
$data = str_repeat('a', 1_000_000);
$before = memory_get_usage();
$compressed = bzcompress($data);
$used = memory_get_usage() - $before;
var_dump(strlen($compressed) < 100);
var_dump($used < 10_000);
var_dump(bzdecompress($compressed) === $data);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
