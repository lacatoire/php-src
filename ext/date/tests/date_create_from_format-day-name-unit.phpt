--TEST--
createFromFormat() only accepts day names for D and l
--FILE--
<?php
date_default_timezone_set('UTC');
foreach (['fortnight', 'ms', 'weekday', 'week'] as $word) {
    var_dump(date_create_from_format('!D, d M Y', "$word, 01 Jan 2020"));
}
foreach (['Wed', 'wednesday'] as $word) {
    echo date_create_from_format('!l, d M Y', "$word, 01 Jan 2020")->format('Y-m-d'), "\n";
}
?>
--EXPECT--
bool(false)
bool(false)
bool(false)
bool(false)
2020-01-01
2020-01-01
