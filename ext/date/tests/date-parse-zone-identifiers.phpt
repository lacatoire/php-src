--TEST--
Every time zone identifier can be read back from a date string
--FILE--
<?php
foreach (DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC) as $identifier) {
    // GMT+0 and GMT-0 are read as the offset +00:00
    if ($identifier === 'GMT+0' || $identifier === 'GMT-0') {
        continue;
    }

    $date = date_create("2024-03-15 14:30:00 $identifier");
    if (!$date || DateTime::getLastErrors() || $date->format('e') !== $identifier) {
        echo $identifier, "\n";
    }
}

echo date_create('2024-03-15 14:30:00 Etc/GMT-10')->format('c e'), "\n";
?>
--EXPECT--
2024-03-15T14:30:00+10:00 Etc/GMT-10
