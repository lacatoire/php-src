--TEST--
date_add() honours "first day of" and "last day of"
--FILE--
<?php
date_default_timezone_set('UTC');
$date = new DateTime('2024-01-10 12:30');

foreach (['first day of next month', 'last day of next month', 'last day of', 'first day of last month'] as $text) {
    $interval = DateInterval::createFromDateString($text);
    echo $text, ': ', date_add(clone $date, $interval)->format('Y-m-d H:i'),
        ' ', (clone $date)->modify($text)->format('Y-m-d H:i'), "\n";
}
?>
--EXPECT--
first day of next month: 2024-02-01 12:30 2024-02-01 12:30
last day of next month: 2024-02-29 12:30 2024-02-29 12:30
last day of: 2024-01-31 12:30 2024-01-31 12:30
first day of last month: 2023-12-01 12:30 2023-12-01 12:30
