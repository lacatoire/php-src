--TEST--
easter_date() with CAL_EASTER_ALWAYS_JULIAN returns the Gregorian date of the Orthodox Easter
--EXTENSIONS--
calendar
--ENV--
TZ=UTC
--INI--
date.timezone=UTC
--FILE--
<?php
foreach ([1970, 2021, 2022, 2023, 2024, 2025, 2037] as $year) {
    $julian_day = juliantojd(3, 21, $year) + easter_days($year, CAL_EASTER_ALWAYS_JULIAN);
    $date = date('D n/j/Y', easter_date($year, CAL_EASTER_ALWAYS_JULIAN));
    var_dump($date, $date === 'Sun ' . jdtogregorian($julian_day));
}
?>
--EXPECT--
string(13) "Sun 4/26/1970"
bool(true)
string(12) "Sun 5/2/2021"
bool(true)
string(13) "Sun 4/24/2022"
bool(true)
string(13) "Sun 4/16/2023"
bool(true)
string(12) "Sun 5/5/2024"
bool(true)
string(13) "Sun 4/20/2025"
bool(true)
string(12) "Sun 4/5/2037"
bool(true)
