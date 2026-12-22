--TEST--
IntlDateFormatter::localtime() does not leak with an invalid date in strict mode
--EXTENSIONS--
intl
--FILE--
<?php
set_error_handler(function (int $level, string $message): bool {
    echo $message, "\n";
    return true;
}, E_WARNING);
$formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: "yyyy-MM-dd");
$formatter->setLenient(false);
ini_set("intl.error_level", (string) E_WARNING);
var_dump($formatter->localtime("2024-02-31"));
echo intl_error_name($formatter->getErrorCode()), "\n";
?>
--EXPECTF--
IntlDateFormatter::localtime(): %slocaltime failed : could not get a field from calendar
bool(false)
U_ILLEGAL_ARGUMENT_ERROR
