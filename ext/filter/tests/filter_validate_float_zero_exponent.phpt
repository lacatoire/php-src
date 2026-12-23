--TEST--
FILTER_VALIDATE_FLOAT accepts zero with a non-zero exponent
--EXTENSIONS--
filter
--FILE--
<?php
foreach (['0E-7', '0e5', '-0.0e1', '0', '1e-400', '0.1e-400'] as $value) {
    var_dump(filter_var($value, FILTER_VALIDATE_FLOAT));
}
?>
--EXPECT--
float(0)
float(0)
float(-0)
float(0)
bool(false)
bool(false)
