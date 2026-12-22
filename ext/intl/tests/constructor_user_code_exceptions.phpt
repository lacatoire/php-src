--TEST--
User code run while the arguments of an intl constructor are parsed does not get exceptions
--EXTENSIONS--
intl
--FILE--
<?php
class Locale_ {
    function __toString(): string {
        var_dump(normalizer_normalize("\xe9"));
        return "en_US";
    }
}

new Collator(new Locale_);
new NumberFormatter(new Locale_, NumberFormatter::DECIMAL);
new IntlDateFormatter(new Locale_);
new IntlDatePatternGenerator(new Locale_);
new MessageFormatter(new Locale_, "{0}");
new ResourceBundle(new Locale_, null);
new IntlGregorianCalendar(null, new Locale_);

try {
    new MessageFormatter("en_US", "{0");
} catch (Throwable $e) {
    echo $e::class, "\n";
}
var_dump(normalizer_normalize("\xe9"));
?>
--EXPECT--
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
IntlException
bool(false)
