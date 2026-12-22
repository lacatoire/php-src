--TEST--
A stringable object is refused as an intl time zone with strict_types
--EXTENSIONS--
intl
--FILE--
<?php
declare(strict_types=1);

class Zone {
    public function __toString(): string { return "Europe/Paris"; }
}
$formatter = new IntlDateFormatter("en_US");
$calendar = IntlCalendar::createInstance();
foreach ([
    fn() => datefmt_create("en_US", 0, 0, new Zone),
    fn() => new IntlDateFormatter("en_US", 0, 0, new Zone),
    fn() => $formatter->setTimeZone(new Zone),
    fn() => datefmt_set_timezone($formatter, new Zone),
    fn() => IntlCalendar::createInstance(new Zone),
    fn() => new IntlGregorianCalendar(new Zone),
    fn() => $calendar->setTimeZone(new Zone),
    fn() => intlcal_set_time_zone($calendar, new Zone),
] as $call) {
    try {
        var_dump($call());
    } catch (Throwable $e) {
        echo $e::class, ": ", $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
TypeError: datefmt_create(): Argument #4 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: IntlDateFormatter::__construct(): Argument #4 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: IntlDateFormatter::setTimeZone(): Argument #1 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: datefmt_set_timezone(): Argument #2 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: IntlCalendar::createInstance(): Argument #1 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: IntlGregorianCalendar::__construct(): Argument #1 ($timezoneOrYear) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: IntlCalendar::setTimeZone(): Argument #1 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
TypeError: intlcal_set_time_zone(): Argument #2 ($timezone) must be of type IntlTimeZone|DateTimeZone|string|null, Zone given
