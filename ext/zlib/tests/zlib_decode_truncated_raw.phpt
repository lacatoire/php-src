--TEST--
zlib_decode() and gzinflate() reject a raw stream missing its last byte
--EXTENSIONS--
zlib
--FILE--
<?php

$truncated = substr(gzdeflate('hello stored world', 0), 0, -1);
var_dump(zlib_decode($truncated));
var_dump(gzinflate($truncated));

?>
--EXPECTF--
Warning: zlib_decode(): data error in %s on line %d
bool(false)

Warning: gzinflate(): data error in %s on line %d
bool(false)
