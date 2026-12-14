--TEST--
strtotime() keeps a base timestamp in the first occurrence of a repeated hour
--FILE--
<?php
date_default_timezone_set('Europe/Paris');
$base = 1792888200; // 2026-10-25T02:30:00+02:00
foreach ([$base, $base + 3600] as $time) {
    var_dump(strtotime('now', $time) - $time, strtotime('+1 sec', $time) - $time);
}
?>
--EXPECT--
int(0)
int(1)
int(0)
int(1)
