--TEST--
filter_var_array() does not return a reference to the "default" option
--EXTENSIONS--
filter
--FILE--
<?php
$default = 18;
$result = filter_var_array(['age' => 'x'], [
    'age' => ['filter' => FILTER_VALIDATE_INT, 'options' => ['default' => &$default]],
]);
var_dump($result);
$result['age'] = 20;
var_dump($default);
?>
--EXPECT--
array(1) {
  ["age"]=>
  int(18)
}
int(18)
