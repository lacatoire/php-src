--TEST--
crypt(): SHA-512 hash with 9-digit rounds and a 16-character salt
--SKIPIF--
<?php
if (getenv("SKIP_SLOW_TESTS")) die("skip slow test");
?>
--FILE--
<?php
$hash = crypt('x', '$6$rounds=100000000$0123456789abcdef$');
var_dump(strlen($hash));
var_dump(str_starts_with($hash, '$6$rounds=100000000$0123456789abcdef$'));
?>
--EXPECT--
int(123)
bool(true)
