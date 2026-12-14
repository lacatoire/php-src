--TEST--
The "o" format is padded to four digits like "Y"
--FILE--
<?php
date_default_timezone_set('UTC');
$time = strtotime('0999-06-15');
echo $week = date('o-\\WW-N', $time), "\n";
var_dump(strtotime($week) === $time, idate('o', $time));
echo (new DateTime('-0005-06-15'))->format('o Y'), "\n";
?>
--EXPECT--
0999-W24-6
bool(true)
int(999)
-0005 -0005
