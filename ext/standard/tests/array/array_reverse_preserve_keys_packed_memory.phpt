--TEST--
array_reverse() with preserved keys does not build a packed array first
--FILE--
<?php
$list = range(0, 99999);
memory_reset_peak_usage();
$before = memory_get_usage();
$reversed = array_reverse($list, true);
$kept = memory_get_usage() - $before;
$peak = memory_get_peak_usage() - $before;
var_dump($peak <= $kept + 4096);
var_dump(array_key_first($reversed), array_key_last($reversed));
?>
--EXPECT--
bool(true)
int(99999)
int(0)
