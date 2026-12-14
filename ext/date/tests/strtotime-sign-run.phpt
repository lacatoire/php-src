--TEST--
A long run of signs is parsed in linear time
--FILE--
<?php
date_default_timezone_set('UTC');
var_dump(strtotime(str_repeat('-', 1000000)), strtotime(str_repeat('+-', 500000)));
$result = date_parse('---');
echo $result['error_count'], ' ', implode(',', array_keys($result['errors'])), "\n";
var_dump(strtotime('+--5 days', 0), date_parse('++05:00')['zone']);
?>
--EXPECT--
bool(false)
bool(false)
3 0,1,2
int(432000)
int(18000)
