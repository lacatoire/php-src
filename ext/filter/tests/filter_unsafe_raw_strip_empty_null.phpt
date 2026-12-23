--TEST--
FILTER_FLAG_EMPTY_STRING_NULL applies to a string emptied by the strip flags
--EXTENSIONS--
filter
--FILE--
<?php
$null = FILTER_FLAG_EMPTY_STRING_NULL;
var_dump(filter_var("\n", FILTER_UNSAFE_RAW, $null | FILTER_FLAG_STRIP_LOW));
var_dump(filter_var("\xff", FILTER_UNSAFE_RAW, $null | FILTER_FLAG_STRIP_HIGH));
var_dump(filter_var("`", FILTER_UNSAFE_RAW, $null | FILTER_FLAG_STRIP_BACKTICK));
var_dump(filter_var("\n", FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW));
var_dump(filter_var("a\n", FILTER_UNSAFE_RAW, $null | FILTER_FLAG_STRIP_LOW));
?>
--EXPECT--
NULL
NULL
NULL
string(0) ""
string(1) "a"
