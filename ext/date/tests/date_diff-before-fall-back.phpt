--TEST--
date_diff() keeps the hours when the later date is just before the end of DST
--FILE--
<?php
$tz = new DateTimeZone('America/New_York');
$end = new DateTimeImmutable('2021-11-07 01:30', $tz);

foreach (['2021-11-01 12:00', '2021-10-07 12:00', '2021-11-05 01:45', '2021-11-06 01:30'] as $from) {
    $start = new DateTimeImmutable($from, $tz);
    $diff = $start->diff($end);
    echo $diff->format('%mm %dd %hh %im'), ' ', $start->add($diff)->format('c'), "\n";
}
?>
--EXPECT--
0m 5d 13h 30m 2021-11-07T01:30:00-04:00
0m 30d 13h 30m 2021-11-07T01:30:00-04:00
0m 1d 23h 45m 2021-11-07T01:30:00-04:00
0m 0d 24h 0m 2021-11-07T01:30:00-04:00
