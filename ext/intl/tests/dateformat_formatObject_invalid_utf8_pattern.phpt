--TEST--
IntlDateFormatter::formatObject() with a pattern that is not valid UTF-8
--EXTENSIONS--
intl
--FILE--
<?php
$date = new DateTime("2024-03-05 14:07:00 UTC");
var_dump(IntlDateFormatter::formatObject($date, "y '\xe0' HH:mm", "en_US"));
echo intl_get_error_message(), "\n";
var_dump(IntlDateFormatter::formatObject($date, "y\0MM", "en_US") === "2024\00003");
?>
--EXPECT--
bool(false)
IntlDateFormatter::formatObject(): error converting pattern to UTF-16: U_INVALID_CHAR_FOUND
bool(true)
