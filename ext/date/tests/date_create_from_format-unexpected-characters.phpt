--TEST--
createFromFormat() does not skip unexpected characters before a meridian or after a sign
--FILE--
<?php
date_default_timezone_set('UTC');
var_dump(date_create_from_format('!g:i A', '10:00 UTC+5 PM'));
var_dump(date_create_from_format('!U', '-abc100'));
echo date_create_from_format('!g:i A', "10:00 \t PM")->format('H:i'), "\n";
echo date_create_from_format('!g:iA', "10:00\u{202F}p.m.")->format('H:i'), "\n";
echo date_create_from_format('!U', '- 100')->format('U'), "\n";
echo strtotime('+ 1 day', 0), "\n";
?>
--EXPECT--
bool(false)
bool(false)
22:00
22:00
-100
86400
