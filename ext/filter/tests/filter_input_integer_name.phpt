--TEST--
filter_input() and filter_has_var() find a variable with an integer name
--EXTENSIONS--
filter
--GET--
5=x&05=y
--FILE--
<?php
foreach (['5', '05', '6'] as $name) {
    var_dump(filter_has_var(INPUT_GET, $name), filter_input(INPUT_GET, $name));
}
?>
--EXPECT--
bool(true)
string(1) "x"
bool(true)
string(1) "y"
bool(false)
NULL
