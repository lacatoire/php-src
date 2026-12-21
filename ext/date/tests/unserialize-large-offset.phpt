--TEST--
Objects with an offset of 25 hours or more can be unserialized
--FILE--
<?php
foreach (['+2500', '-9959'] as $offset) {
    $date = date_create_immutable_from_format('Y-m-d H:i O', "2024-01-01 12:00 $offset");
    echo unserialize(serialize($date))->format('c'), "\n";
    eval('echo ' . var_export($date, true) . '->format("c"), "\n";');
}
?>
--EXPECT--
2024-01-01T12:00:00+25:00
2024-01-01T12:00:00+25:00
2024-01-01T12:00:00-99:59
2024-01-01T12:00:00-99:59
