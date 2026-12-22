--TEST--
IntlDateFormatter applies the pattern given at creation like setPattern()
--EXTENSIONS--
intl
--FILE--
<?php
function check(string $locale, ?IntlCalendar $calendar, string $pattern, string $date): void {
    $formatter = new IntlDateFormatter($locale, IntlDateFormatter::FULL, IntlDateFormatter::NONE, "UTC", $calendar, $pattern);
    $created = $formatter->format(new DateTime($date));
    $formatter->setPattern($pattern);
    var_dump($created === $formatter->format(new DateTime($date)));
}

check("en_US", null, "h:mm b", "2019-06-08 12:30 UTC");
$calendar = IntlCalendar::createInstance("UTC", "ja_JP@calendar=japanese");
check("ja_JP@calendar=japanese", $calendar, "Gy年M月d日", "2019-06-08 12:30 UTC");

$formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: "yyyy-MM-ddTHH:mm:ss");
var_dump($formatter->getPattern());
?>
--EXPECT--
bool(true)
bool(true)
string(19) "yyyy-MM-ddTHH:mm:ss"
