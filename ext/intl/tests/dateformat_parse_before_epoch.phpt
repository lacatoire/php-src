--TEST--
IntlDateFormatter::parse() and parseToCalendar() round down before 1970
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: "yyyy-MM-dd HH:mm:ss");
$calendar = IntlCalendar::createInstance("UTC");
$calendar->setTime(500);
$formatter->setCalendar($calendar);
var_dump($formatter->parse("1969-12-31 00:00:00"));
var_dump($formatter->parseToCalendar("1969-12-31 00:00:00"));

$formatter->setPattern("yyyy-MM-dd HH:mm:ss.SSS");
var_dump($formatter->parse("1969-12-31 23:59:58.500"));
var_dump($formatter->parse("1970-01-01 00:00:01.500"));
?>
--EXPECT--
int(-86400)
int(-86400)
int(-2)
int(1)
