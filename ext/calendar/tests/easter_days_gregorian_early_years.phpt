--TEST--
easter_days(): CAL_EASTER_ALWAYS_GREGORIAN before the year 1600
--EXTENSIONS--
calendar
--FILE--
<?php
// The Gregorian Easter cycle is 5,700,000 years long
$differences = 0;
for ($year = 1; $year <= 2100; $year++) {
    if (easter_days($year, CAL_EASTER_ALWAYS_GREGORIAN) !== easter_days($year + 5700000, CAL_EASTER_ALWAYS_GREGORIAN)) {
        $differences++;
    }
}
var_dump($differences);
var_dump(easter_days(1500, CAL_EASTER_ALWAYS_GREGORIAN));
?>
--EXPECT--
int(0)
int(11)
