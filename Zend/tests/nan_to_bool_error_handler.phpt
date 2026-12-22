--TEST--
NAN converted to bool: the error handler changes the variable
--FILE--
<?php
set_error_handler(function () {
    $GLOBALS['value'] = 0.0;
    return true;
});

$value = NAN;
var_dump((bool) $value);

$value = NAN;
echo $value ? "true\n" : "false\n";

set_error_handler(function () {
    unset($GLOBALS['value']);
    return true;
});
$value = NAN;
$reference = &$value;
unset($reference);
var_dump((bool) $value);
?>
--EXPECT--
bool(true)
true
bool(true)
