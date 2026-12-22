--TEST--
dns_get_record() keeps the empty strings of a TXT record
--SKIPIF--
<?php require "skipif.inc"; ?>
--FILE--
<?php
foreach (['txt2', 'txt3'] as $name) {
    $record = dns_get_record("$name.basic.dnstest.php.net", DNS_TXT)[0];
    echo json_encode([$record['txt'], $record['entries']]), "\n";
}
?>
--EXPECT--
["ab",["a","","b"]]
["",[""]]
