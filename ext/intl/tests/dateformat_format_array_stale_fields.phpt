--TEST--
IntlDateFormatter::format() with an array does not reuse the fields of a previous call
--EXTENSIONS--
intl
--INI--
date.timezone=America/New_York
--FILE--
<?php
$formatter = new IntlDateFormatter("en_US", timezone: "America/New_York", pattern: "yyyy-MM-dd HH:mm:ss.SSS zzz");
$winter = localtime(mktime(12, 0, 0, 1, 15, 2024), true);
echo $formatter->format($winter), "\n";
$formatter->parseToCalendar("2024-07-01 12:00:00.123 EDT");
echo $formatter->format($winter), "\n";
?>
--EXPECT--
2024-01-15 12:00:00.000 EST
2024-01-15 12:00:00.000 EST
