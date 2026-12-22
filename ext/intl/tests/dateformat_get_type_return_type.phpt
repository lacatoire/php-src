--TEST--
Return type of the IntlDateFormatter date and time type getters
--EXTENSIONS--
intl
--FILE--
<?php
echo (new ReflectionMethod("IntlDateFormatter", "getDateType"))->getTentativeReturnType(), "\n";
echo (new ReflectionMethod("IntlDateFormatter", "getTimeType"))->getTentativeReturnType(), "\n";
echo (new ReflectionFunction("datefmt_get_datetype"))->getReturnType(), "\n";
echo (new ReflectionFunction("datefmt_get_timetype"))->getReturnType(), "\n";
?>
--EXPECT--
int
int
int
int
