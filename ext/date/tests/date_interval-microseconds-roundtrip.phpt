--TEST--
DateInterval microseconds survive a round trip through $f
--FILE--
<?php
$count = 0;
$interval = new DateInterval('PT0S');
for ($us = 0; $us < 1000000; $us += 7) {
    $interval->f = $us / 1000000;
    $interval->f = $interval->f;
    $count += unserialize(serialize($interval))->format('%f') !== (string) $us;
}
var_dump($count);
?>
--EXPECT--
int(0)
