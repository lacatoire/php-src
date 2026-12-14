--TEST--
Time zone identifiers are spelled as in the database, whatever the case used
--FILE--
<?php
date_default_timezone_set('europe/paris');
echo date_default_timezone_get(), "\n";
echo (new DateTimeZone('AMERICA/new_york'))->getName(), "\n";

$start = new DateTime('2026-01-01', new DateTimeZone('Europe/Paris'));
$diff = $start->diff(new DateTime('2026-07-01'));
echo "{$diff->m} months {$diff->d} days {$diff->h} h\n";
?>
--EXPECT--
Europe/Paris
America/New_York
6 months 0 days 0 h
