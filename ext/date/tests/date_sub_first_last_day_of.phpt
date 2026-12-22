--TEST--
date_sub() refuses an interval with "first day of" or "last day of"
--FILE--
<?php
foreach (['first day of next month', 'last day of next month'] as $text) {
    $interval = DateInterval::createFromDateString($text);
    echo date_sub(new DateTime('2024-05-15'), $interval)->format('Y-m-d'), "\n";
    foreach ([new DateTime('2024-05-15'), new DateTimeImmutable('2024-05-15')] as $date) {
        try {
            var_dump($date->sub($interval));
        } catch (Throwable $e) {
            echo $e::class, ': ', $e->getMessage(), "\n";
        }
    }
}
?>
--EXPECTF--
Warning: date_sub(): Only non-special relative time specifications are supported for subtraction in %s on line %d
2024-05-15
DateInvalidOperationException: DateTime::sub(): Only non-special relative time specifications are supported for subtraction
DateInvalidOperationException: DateTimeImmutable::sub(): Only non-special relative time specifications are supported for subtraction

Warning: date_sub(): Only non-special relative time specifications are supported for subtraction in %s on line %d
2024-05-15
DateInvalidOperationException: DateTime::sub(): Only non-special relative time specifications are supported for subtraction
DateInvalidOperationException: DateTimeImmutable::sub(): Only non-special relative time specifications are supported for subtraction
