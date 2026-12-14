--TEST--
date_diff() across a 30 minute DST transition
--FILE--
<?php
$tz = new DateTimeZone('Australia/Lord_Howe');
foreach ([['2025-10-05 01:45', '2025-10-05 02:45'], ['2025-04-06 00:45', '2025-04-06 02:30']] as [$from, $to]) {
    $start = new DateTime($from, $tz);
    echo $start->diff(new DateTime($to, $tz))->format('%R %H:%I'), "\n";
}
?>
--EXPECT--
+ 00:30
+ 02:15
