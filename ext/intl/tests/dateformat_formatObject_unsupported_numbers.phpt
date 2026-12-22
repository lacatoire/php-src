--TEST--
IntlDateFormatter::formatObject() with an unknown numbering system in the locale
--EXTENSIONS--
intl
--FILE--
<?php
$date = new DateTime("2024-01-02 03:04:05 UTC");
var_dump(IntlDateFormatter::formatObject($date, null, "ar@numbers=arabic"));
echo intl_error_name(intl_get_error_code()), "\n";
?>
--EXPECT--
bool(false)
U_UNSUPPORTED_ERROR
