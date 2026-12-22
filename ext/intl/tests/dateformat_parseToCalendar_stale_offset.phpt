--TEST--
IntlDateFormatter::parseToCalendar() does not reuse the offset of the previous text
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlDateFormatter('en_US', IntlDateFormatter::NONE, IntlDateFormatter::NONE, 'UTC', null, 'yyyy-MM-dd HH:mm:ss zzz');
foreach (['PDT', 'UTC', '+0200'] as $zone) {
    $timestamp = $formatter->parseToCalendar("2024-07-01 12:00:00 $zone");
    echo $zone, ': ', gmdate('H:i', $timestamp), "\n";
}

$formatter->parseToCalendar("2024-07-01 12:00:00 PDT");
echo $formatter->localtime("2024-07-01 12:00:00 UTC")['tm_hour'], "\n";
?>
--EXPECT--
PDT: 19:00
UTC: 12:00
+0200: 10:00
12
