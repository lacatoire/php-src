--TEST--
datefmt_create() and locale_lookup() do not depend on intl calls made by user code
--EXTENSIONS--
intl
--FILE--
<?php
class UserLocale {
    public function __toString(): string {
        normalizer_normalize("\xff");
        return "en_US";
    }
}
echo datefmt_create(new UserLocale(), timezone: "UTC", pattern: "y")->format(0), "\n";
var_dump(locale_lookup(["en_US"], new UserLocale()));

set_error_handler(function (int $level, string $message): bool {
    normalizer_normalize("a");
    return true;
});
ini_set("intl.error_level", (string) E_WARNING);
var_dump(datefmt_create("en_US", calendar: 99));
?>
--EXPECT--
1970
string(5) "en_US"
NULL
