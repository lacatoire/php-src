--TEST--
date_add() and date_sub() with microseconds around a DST transition
--FILE--
<?php
$tz = new DateTimeZone('Europe/Amsterdam');
$interval = new DateInterval('PT1H');

$date = (new DateTimeImmutable('@1698539400'))->setTimezone($tz);
echo $date->add($interval)->format('U.u'), "\n";
$interval->f = 0.000001;
echo $date->add($interval)->format('U.u'), "\n";

$interval = new DateInterval('PT0S');
$interval->f = 0.000001;
$date = (new DateTimeImmutable('@1698541200'))->setTimezone($tz);
echo $date->sub($interval)->format('U.u'), "\n";
$date = (new DateTimeImmutable('@1698541199.999999'))->setTimezone($tz);
echo $date->add($interval)->format('U.u'), "\n";
?>
--EXPECT--
1698543000.000000
1698543000.000001
1698541199.999999
1698541200.000000
