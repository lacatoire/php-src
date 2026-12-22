--TEST--
IntlDateFormatter::formatObject() with references in the array of styles
--EXTENSIONS--
intl
--FILE--
<?php
$date = new DateTimeImmutable("2024-01-02 03:04:05 UTC");
$format = ["2", "-1"];
foreach ($format as &$style) {
    $style = (int) $style;
}
unset($style);
var_dump(IntlDateFormatter::formatObject($date, $format, "en_US"));
echo intl_get_error_message(), "\n";
?>
--EXPECT--
string(11) "Jan 2, 2024"
U_ZERO_ERROR
