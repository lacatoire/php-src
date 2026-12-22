--TEST--
DateTime::modify() keeps the time zone with the literal date of the Unix epoch
--FILE--
<?php
foreach (['1970-01-01T00:00:00+00:00', '1970-01-01T00:00:01+00:00', '@0', '@0.5'] as $modifier) {
    $date = new DateTime('2024-06-15 12:00', new DateTimeZone('Europe/Paris'));
    $date->modify($modifier);
    $date->modify('2024-07-01 12:00');
    echo $date->format('c e'), "\n";
}
?>
--EXPECT--
2024-07-01T12:00:00+02:00 Europe/Paris
2024-07-01T12:00:00+02:00 Europe/Paris
2024-07-01T12:00:00+00:00 +00:00
2024-07-01T12:00:00+00:00 +00:00
