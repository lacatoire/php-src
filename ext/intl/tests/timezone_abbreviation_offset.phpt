--TEST--
The offset of a DateTimeZone abbreviation is kept by intl
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlDateFormatter('en_US', pattern: 'HH:mm xxx');
foreach (['Z', 'BST', 'EDT', 'CEST', 'PST', 'IST'] as $zone) {
    $date = new DateTime("2024-01-15 12:00 $zone");
    var_dump($formatter->setTimeZone($date->getTimezone()));
    echo $zone, ': ', $date->format('H:i P'), ', ', $formatter->format($date), ', ',
        IntlDateFormatter::formatObject($date, 'HH:mm xxx'), "\n";
}
?>
--EXPECT--
bool(true)
Z: 12:00 +00:00, 12:00 +00:00, 12:00 +00:00
bool(true)
BST: 12:00 +01:00, 12:00 +01:00, 12:00 +01:00
bool(true)
EDT: 12:00 -04:00, 12:00 -04:00, 12:00 -04:00
bool(true)
CEST: 12:00 +02:00, 12:00 +02:00, 12:00 +02:00
bool(true)
PST: 12:00 -08:00, 12:00 -08:00, 12:00 -08:00
bool(true)
IST: 12:00 +02:00, 12:00 +02:00, 12:00 +02:00
