--TEST--
__clone() can use the copied ICU object in subclasses of the intl classes
--EXTENSIONS--
intl
--SKIPIF--
<?php if (!class_exists("Spoofchecker")) die("skip Spoofchecker is not available"); ?>
--FILE--
<?php
class A extends IntlDateFormatter { function __clone() { $this->setPattern("yyyy"); } }
class B extends NumberFormatter { function __clone() { $this->setAttribute(self::FRACTION_DIGITS, 2); } }
class C extends MessageFormatter { function __clone() { $this->setPattern("copy {0}"); } }
class D extends IntlGregorianCalendar { function __clone() { $this->setTime(1000.0); } }
class E extends IntlRuleBasedBreakIterator { function __clone() { $this->setText("copy"); } }
class F extends IntlDatePatternGenerator { public $pattern; function __clone() { $this->pattern = $this->getBestPattern("yyyy"); } }
class G extends Spoofchecker { public $suspicious; function __clone() { $this->suspicious = $this->isSuspicious("copy"); } }

echo (clone new A("en_US", timezone: "UTC", pattern: "MM"))->format(0), "\n";
echo (clone new B("en_US", NumberFormatter::DECIMAL))->format(1), "\n";
echo (clone new C("en_US", "original {0}"))->format([1]), "\n";
echo (clone new D())->getTime(), "\n";
echo (clone new E("[a-z]+;"))->getText(), "\n";
echo (clone new F("en_US"))->pattern, "\n";
var_dump((clone new G())->suspicious);

class Unconstructed extends NumberFormatter {
    function __construct() {}
    function __clone() { echo "not called\n"; }
}
try {
    clone new Unconstructed();
} catch (Throwable $e) {
    echo $e::class, ": ", $e->getMessage(), "\n";
}
?>
--EXPECT--
1970
1.00
copy 1
1000
copy
yyyy
bool(false)
Error: Cannot clone uninitialized NumberFormatter
