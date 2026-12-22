--TEST--
IntlDateFormatter and NumberFormatter accept the root locale
--EXTENSIONS--
intl
--FILE--
<?php
foreach (["root", "und", "xx"] as $locale) {
    try {
        echo (new IntlDateFormatter($locale, timezone: "UTC", pattern: "y"))->format(0), "\n";
    } catch (Throwable $e) {
        echo $e::class, ": ", $e->getMessage(), "\n";
    }
    try {
        echo (new NumberFormatter($locale, NumberFormatter::DECIMAL))->format(1.5), "\n";
    } catch (Throwable $e) {
        echo $e::class, ": ", $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
1970
1.5
1970
1.5
ValueError: IntlDateFormatter::__construct(): Argument #1 ($locale) "xx" is invalid
ValueError: NumberFormatter::__construct(): Argument #1 ($locale) "xx" is invalid
