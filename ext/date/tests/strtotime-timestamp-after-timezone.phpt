--TEST--
strtotime() and date_parse(): "@timestamp" after a time zone keeps the parsed date
--FILE--
<?php

date_default_timezone_set('UTC');

var_dump(strtotime('2024-01-01T12:00:00Z @5'));
var_dump(strtotime('2024-01-01T12:00:00Z @5.123456'));
var_dump(strtotime('@5 UTC'));

$parsed = date_parse('2024-01-01T12:00:00Z @5');
echo "{$parsed['year']}-{$parsed['month']}-{$parsed['day']} {$parsed['hour']}:{$parsed['minute']}:{$parsed['second']}\n";
var_dump($parsed['warning_count'], $parsed['error_count']);

?>
--EXPECT--
int(1704110400)
int(1704110400)
int(5)
2024-1-1 12:0:0
int(1)
int(0)
