--TEST--
IntlTimeZone::toDateTimeZone() keeps daylight saving time for CET, EET, MET and WET
--EXTENSIONS--
intl
--FILE--
<?php
$summer = new DateTime('2024-07-15 12:00 UTC');
foreach (['CET', 'EET', 'MET', 'WET', 'Europe/Paris'] as $id) {
    $zone = IntlTimeZone::createTimeZone($id)->toDateTimeZone();
    $calendar = IntlCalendar::createInstance($id);
    $calendar->setTime(1721044800000);
    echo $zone->getName(), ' ', $zone->getOffset($summer), ' ', $calendar->toDateTime()->format('H:i P'), "\n";
}
?>
--EXPECT--
CET 7200 14:00 +02:00
EET 10800 15:00 +03:00
MET 7200 14:00 +02:00
WET 3600 13:00 +01:00
Europe/Paris 7200 14:00 +02:00
