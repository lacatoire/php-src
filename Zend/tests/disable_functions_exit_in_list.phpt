--TEST--
disable_functions: the warning only names the function that cannot be disabled
--INI--
disable_functions=exit,system
--FILE--
<?php
var_dump(function_exists('exit'), function_exists('system'));
?>
--EXPECTF--
Warning: Cannot disable function exit() in Unknown on line 0
bool(true)
bool(false)
