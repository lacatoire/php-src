--TEST--
IntlDateFormatter::formatObject() when the conversion of the format changes the default locale
--EXTENSIONS--
intl
--FILE--
<?php
class Pattern {
    public function __toString(): string {
        Locale::setDefault(strrev("ED_ed"));
        return "MMMM";
    }
}
Locale::setDefault(strrev("RF_rf"));
echo IntlDateFormatter::formatObject(new DateTime("2026-03-01 UTC"), new Pattern()), "\n";
?>
--EXPECT--
März
