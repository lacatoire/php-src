--TEST--
An offset before a time zone identifier selects the occurrence of a repeated local time
--FILE--
<?php
$inputs = [
    '2024-10-27 02:30:00 +02:00 Europe/Paris',
    '2024-10-27 02:30:00 +01:00 Europe/Paris',
    '2024-11-03 01:30:00 -04:00 America/New_York',
    '2024-11-03 01:30:00 -05:00 America/New_York',
];

foreach ($inputs as $input) {
    echo date_create_from_format('!Y-m-d H:i:s P e', $input)->format('P e'), "\n";
}
?>
--EXPECT--
+02:00 Europe/Paris
+01:00 Europe/Paris
-04:00 America/New_York
-05:00 America/New_York
