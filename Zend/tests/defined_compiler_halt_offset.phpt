--TEST--
defined("__COMPILER_HALT_OFFSET__") with a literal name
--FILE--
<?php
$name = "__COMPILER_HALT_OFFSET__";
var_dump(defined("__COMPILER_HALT_OFFSET__"));
var_dump(defined($name));
__halt_compiler();data
--EXPECT--
bool(true)
bool(true)
