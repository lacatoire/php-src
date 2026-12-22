--TEST--
IntlDateFormatter::format() reports the first error of an array once
--EXTENSIONS--
intl
--INI--
intl.use_exceptions=1
--FILE--
<?php
$formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: "yyyy-MM-dd");
$formatter->setLenient(false);
foreach ([["tm_mday" => 15, "tm_mon" => "5", "tm_year" => 124], ["tm_mday" => 45, "tm_mon" => 5, "tm_year" => 124]] as $date) {
    try {
        var_dump($formatter->format($date));
    } catch (Throwable $e) {
        echo $e::class, ": ", $e->getMessage(), "\n";
        var_dump($e->getPrevious());
        echo $formatter->getErrorMessage(), "\n";
    }
}
?>
--EXPECT--
IntlException: IntlDateFormatter::format(): parameter array contains a non-integer element for key 'tm_mon'
NULL
IntlDateFormatter::format(): parameter array contains a non-integer element for key 'tm_mon': U_ILLEGAL_ARGUMENT_ERROR
IntlException: IntlDateFormatter::format(): date formatting failed
NULL
IntlDateFormatter::format(): date formatting failed: U_ILLEGAL_ARGUMENT_ERROR
