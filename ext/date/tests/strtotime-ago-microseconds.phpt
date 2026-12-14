--TEST--
"ago" also negates relative microseconds
--FILE--
<?php
date_default_timezone_set('UTC');
echo date_create('2024-06-15 12:00:00.750 500 ms ago')->format('H:i:s.u'), "\n";
echo date_create('2024-06-15 12:00:00.750 1 sec 500 ms ago')->format('H:i:s.u'), "\n";
echo DateInterval::createFromDateString('3 usec ago')->f, "\n";
?>
--EXPECT--
12:00:00.250000
11:59:59.250000
-3.0E-6
