--TEST--
Collator::getSortKey() with keys on both sides of the stack buffer size
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');

var_dump(bin2hex($collator->getSortKey('a')));
$short = $collator->getSortKey(str_repeat('Catherine ', 5));
$long = $collator->getSortKey(str_repeat('Catherine ', 400));
var_dump(strlen($short) < 1024, strlen($long) > 1024);
var_dump($short < $long, $collator->getSortKey('') === "");
?>
--EXPECT--
string(10) "2b01050105"
bool(true)
bool(true)
bool(true)
bool(false)
