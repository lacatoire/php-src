--TEST--
dns_get_record() with A6 records whose prefix is not aligned on 16 bits
--SKIPIF--
<?php require "skipif.inc"; ?>
--FILE--
<?php
foreach ([56, 60, 64, 68] as $length) {
    $record = dns_get_record("a6-$length.basic.dnstest.php.net", DNS_A6)[0];
    echo $record['masklen'], ' ', $record['ipv6'], ' ', $record['chain'], "\n";
}
?>
--EXPECT--
56 ::4:5566:7788:99aa:bbcc c.d
60 ::4:5566:7788:99aa:bbcc c.d
64 ::5566:7788:99aa:bbcc c.d
68 ::566:7788:99aa:bbcc c.d
