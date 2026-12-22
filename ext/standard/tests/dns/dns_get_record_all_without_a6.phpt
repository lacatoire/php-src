--TEST--
dns_get_record(): DNS_ALL does not include DNS_A6, which can still be requested
--SKIPIF--
<?php require "skipif.inc"; ?>
--FILE--
<?php
foreach ([DNS_ALL, DNS_A6, DNS_ALL | DNS_A6] as $type) {
    $records = dns_get_record('a6.basic.dnstest.php.net', $type);
    echo json_encode(array_column($records, 'type')), "\n";
}
?>
--EXPECT--
["A"]
["A6"]
["A","A6"]
