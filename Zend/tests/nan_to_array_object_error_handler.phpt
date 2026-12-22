--TEST--
NAN converted to array and object: the error handler changes the variable
--FILE--
<?php
set_error_handler(function () {
    $GLOBALS['value'] = str_repeat('changed', 2);
    return true;
});

$value = NAN;
var_dump((array) $value);

$value = NAN;
var_dump((object) $value);
?>
--EXPECTF--
array(1) {
  [0]=>
  float(NAN)
}
object(stdClass)#%d (1) {
  ["scalar"]=>
  float(NAN)
}
