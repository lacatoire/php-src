--TEST--
FILTER_VALIDATE_FLOAT does not accept a NUL byte as a thousands separator
--EXTENSIONS--
filter
--FILE--
<?php
var_dump(filter_var("1\x00234", FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_THOUSAND));
var_dump(filter_var("1,234", FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_THOUSAND));
var_dump(filter_var("12", FILTER_VALIDATE_FLOAT, ['options' => ['decimal' => "\0"]]));
?>
--EXPECT--
bool(false)
float(1234)
float(12)
