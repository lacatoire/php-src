--TEST--
IntlDateFormatter parsing methods report an offset past the end of the string
--EXTENSIONS--
intl
--FILE--
<?php
$formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: "yyyy-MM-dd");
foreach (["parse", "parseToCalendar", "localtime"] as $method) {
    $offset = 11;
    var_dump($formatter->$method("2023-11-14", $offset));
    echo intl_get_error_message(), "\n";
}

ini_set("intl.use_exceptions", 1);
try {
    $formatter->parse("2023-11-14", $offset);
} catch (Throwable $e) {
    echo $e::class, ": ", $e->getMessage(), "\n";
}
?>
--EXPECT--
bool(false)
IntlDateFormatter::parse(): String index is out of valid range.: U_ILLEGAL_ARGUMENT_ERROR
bool(false)
IntlDateFormatter::parseToCalendar(): String index is out of valid range.: U_ILLEGAL_ARGUMENT_ERROR
bool(false)
IntlDateFormatter::localtime(): String index is out of valid range.: U_ILLEGAL_ARGUMENT_ERROR
IntlException: IntlDateFormatter::parse(): String index is out of valid range.
