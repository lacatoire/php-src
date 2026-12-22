--TEST--
dns_get_record() skips a record without data instead of dropping the records after it
--SKIPIF--
<?php require "skipif.inc"; ?>
--FILE--
<?php
// The server gives the records in any order
for ($i = 0; $i < 10; $i++) {
    $records = dns_get_record('apl1.basic.dnstest.php.net', 42, raw: true);
    if (count($records) !== 8) {
        echo count($records), " records instead of 8\n";
        break;
    }
}
echo "Done\n";
?>
--EXPECT--
Done
