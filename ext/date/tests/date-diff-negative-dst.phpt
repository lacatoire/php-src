--TEST--
date_diff() in a zone with a negative DST
--FILE--
<?php
$timezone = new DateTimeZone('Europe/Dublin');
$pairs = [
    ['2025-10-26 00:45 UTC', '2025-10-26 01:15 UTC'],
    ['2025-03-28 19:00 UTC', '2025-03-30 01:00 UTC'],
];

foreach ($pairs as [$from, $to]) {
    $start = (new DateTime($from))->setTimezone($timezone);
    $end = (new DateTime($to))->setTimezone($timezone);
    echo $start->diff($end)->format('%R %ad %H:%I'), "\n";
}
?>
--EXPECT--
+ 0d 00:30
+ 1d 06:00
