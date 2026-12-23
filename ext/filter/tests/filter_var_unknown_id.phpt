--TEST--
filter_var() with IDs that are not filters
--EXTENSIONS--
filter
--FILE--
<?php
foreach ([256, 260, 512, 521, 524] as $id) {
    var_dump(filter_var("O'R", $id));
}
var_dump(filter_var('1', FILTER_VALIDATE_INT), filter_var('1', FILTER_CALLBACK, ['options' => 'intval']));
?>
--EXPECTF--
Warning: filter_var(): Unknown filter with ID 256 in %s on line %d
bool(false)

Warning: filter_var(): Unknown filter with ID 260 in %s on line %d
bool(false)

Warning: filter_var(): Unknown filter with ID 512 in %s on line %d
bool(false)

Warning: filter_var(): Unknown filter with ID 521 in %s on line %d
bool(false)

Warning: filter_var(): Unknown filter with ID 524 in %s on line %d
bool(false)
int(1)
int(1)
