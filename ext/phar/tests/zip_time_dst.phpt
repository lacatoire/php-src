--TEST--
The time of a zip entry does not depend on the current DST state
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--ENV--
TZ=CET-1CEST,M3.5.0,M10.5.0/3
--FILE--
<?php
$times = [];
foreach ([1, 7] as $month) {
    $date = ((2026 - 1980) << 9) | ($month << 5) | 15;
    $local = pack('vvvvvVVVvv', 20, 0, 0, 12 << 11, $date, crc32('a'), 1, 1, 5, 0);
    $entry = "PK\3\4" . $local . 'a.txta';
    $central = "PK\1\2" . pack('v', 20) . $local . pack('vvvVV', 0, 0, 0, 0, 0) . 'a.txt';
    file_put_contents(__DIR__ . '/zip_time_dst.' . $month . '.zip', $entry . $central
        . "PK\5\6" . pack('vvvvVVv', 0, 0, 1, 1, strlen($central), strlen($entry), 0));
    echo gmdate('Y-m-d H:i', filemtime('phar://' . __DIR__ . '/zip_time_dst.' . $month . '.zip/a.txt')), "\n";
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/zip_time_dst.1.zip');
@unlink(__DIR__ . '/zip_time_dst.7.zip');
?>
--EXPECT--
2026-01-15 11:00
2026-07-15 10:00
