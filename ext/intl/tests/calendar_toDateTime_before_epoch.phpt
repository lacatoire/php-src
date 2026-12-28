--TEST--
IntlCalendar::toDateTime(): instants before the epoch with milliseconds
--EXTENSIONS--
intl
--FILE--
<?php
$calendar = IntlCalendar::createInstance('UTC');
foreach ([-86400001.0, -1500.0, -1000.0, -1.0, 0.0, 1500.0] as $time) {
    $calendar->setTime($time);
    printf("%d: %02d, %s\n", $time, $calendar->get(IntlCalendar::FIELD_SECOND), $calendar->toDateTime()->format('Y-m-d H:i:s'));
}
?>
--EXPECT--
-86400001: 59, 1969-12-30 23:59:59
-1500: 58, 1969-12-31 23:59:58
-1000: 59, 1969-12-31 23:59:59
-1: 59, 1969-12-31 23:59:59
0: 00, 1970-01-01 00:00:00
1500: 01, 1970-01-01 00:00:01
