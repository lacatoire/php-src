--TEST--
fclose() of a popen() stream whose command fails
--FILE--
<?php
$handle = popen('exit 3', 'r');
var_dump(fclose($handle));
$handle = popen('exit 3', 'r');
var_dump(pclose($handle));
?>
--EXPECT--
bool(true)
int(3)
