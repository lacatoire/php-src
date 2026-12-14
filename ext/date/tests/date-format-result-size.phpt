--TEST--
Formatted dates do not keep the formatting buffer
--FILE--
<?php
date_default_timezone_set('UTC');
$interval = new DateInterval('P1D');
$before = memory_get_usage();
for ($i = 0; $i < 10000; $i++) {
    $results[] = date('Y-m-d', $i);
    $results[] = $interval->format('%a days');
}
var_dump((memory_get_usage() - $before) / 20000 < 120);
?>
--EXPECT--
bool(true)
