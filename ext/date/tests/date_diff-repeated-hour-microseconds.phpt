--TEST--
date_diff() with microseconds across the repeated hour
--FILE--
<?php
$tz = new DateTimeZone('Europe/Paris');
$a = (new DateTime('@1761438600.7'))->setTimezone($tz);
$b = (new DateTime('@1761441000.2'))->setTimezone($tz);
echo $a->diff($b)->format('%R %H:%I:%S.%F'), "\n";
echo $b->diff($a)->format('%R %H:%I:%S.%F'), "\n";
?>
--EXPECT--
+ 00:39:59.500000
- 00:39:59.500000
