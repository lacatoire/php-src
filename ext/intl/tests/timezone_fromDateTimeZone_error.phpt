--TEST--
IntlTimeZone::fromDateTimeZone(): argument errors
--INI--
date.timezone=Atlantic/Azores
--EXTENSIONS--
intl
--FILE--
<?php

$dt = new DateTime('2012-08-01 00:00:00 +24:00');
var_dump(IntlTimeZone::fromDateTimeZone($dt->getTimeZone()));
var_dump(intl_get_error_message());

?>
--EXPECT--
NULL
string(107) "IntlTimeZone::fromDateTimeZone(): object has a time zone offset that is too large: U_ILLEGAL_ARGUMENT_ERROR"
