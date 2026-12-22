--TEST--
IntlDateFormatter::localtime() and parseToCalendar() with the weekday after the day
--EXTENSIONS--
intl
--FILE--
<?php
function show(string $pattern, string $text): void {
    $formatter = new IntlDateFormatter("en_US", timezone: "UTC", pattern: $pattern);
    $calendar = IntlCalendar::createInstance("UTC");
    $calendar->setTime(0);
    $formatter->setCalendar($calendar);
    echo gmdate("Y-m-d H:i", $formatter->parseToCalendar($text)), "\n";
    $formatter->setCalendar($calendar);
    $fields = $formatter->localtime($text);
    printf("%d-%02d-%02d %02d:%02d\n", $fields["tm_year"] + 1900, $fields["tm_mon"] + 1, $fields["tm_mday"], $fields["tm_hour"], $fields["tm_min"]);
}

show("yyyy-MM-dd EEEE", "2024-02-29 Thursday");
show("EEEE yyyy-MM-dd", "Thursday 2024-02-29");
echo "Without a day:\n";
show("HH:mm", "12:30");
show("EEEE", "Saturday");
?>
--EXPECT--
2024-02-29 00:00
2024-02-29 00:00
2024-02-29 00:00
2024-02-29 00:00
Without a day:
1970-01-01 12:30
1970-01-01 12:30
1970-01-03 00:00
1970-01-03 00:00
