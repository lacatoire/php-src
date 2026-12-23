--TEST--
The path of the MAGIC variable is shown when it cannot be loaded
--EXTENSIONS--
fileinfo
--ENV--
MAGIC=/does/not/exist
--FILE--
<?php
var_dump(finfo_open());
?>
--EXPECTF--
%aWarning: finfo_open(): Failed to load magic database at "/does/not/exist" in %s on line %d
bool(false)
