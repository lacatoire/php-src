--TEST--
An unknown filter in the "filter" key emits a warning
--EXTENSIONS--
filter
--FILE--
<?php
var_dump(filter_var_array(['n' => '<b>'], ['n' => ['filter' => 99999]]));
var_dump(filter_var('<b>', FILTER_VALIDATE_INT, ['filter' => 99999]));
var_dump(filter_var_array(['n' => '5'], ['n' => ['filter' => FILTER_VALIDATE_INT]]));
?>
--EXPECTF--
Warning: filter_var_array(): Unknown filter with ID 99999 in %s on line %d
array(1) {
  ["n"]=>
  string(3) "<b>"
}

Warning: filter_var(): Unknown filter with ID 99999 in %s on line %d
string(3) "<b>"
array(1) {
  ["n"]=>
  int(5)
}
