--TEST--
dns_get_record() writes AAAA addresses like inet_ntop()
--SKIPIF--
<?php require "skipif.inc"; ?>
--FILE--
<?php
foreach (['aaaa1', 'aaaa2', 'aaaa3', 'aaaa4'] as $name) {
    $address = dns_get_record("$name.basic.dnstest.php.net", DNS_AAAA)[0]['ipv6'];
    var_dump($address, $address === inet_ntop(inet_pton($address)));
}
?>
--EXPECT--
string(33) "2001:db8:f12f:83:face:b00c:0:25de"
bool(true)
string(13) "2001:0:0:1::1"
bool(true)
string(16) "::ffff:192.0.2.1"
bool(true)
string(2) "::"
bool(true)
