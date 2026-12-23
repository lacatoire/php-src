--TEST--
Overwriting a rule passed by reference in its callback
--EXTENSIONS--
filter
--FILE--
<?php
$rule = [
    'filter' => FILTER_CALLBACK,
    'options' => function ($value) {
        global $rule, $other;
        $rule = null;
        for ($i = 0; $i < 5; $i++) {
            $other[] = ['a' => $i, 'b' => ['default' => "unrelated $i"]];
        }
        return false;
    },
];
$definition = ['x' => &$rule];
var_dump(filter_var_array(['x' => 'v'], $definition));
?>
--EXPECT--
array(1) {
  ["x"]=>
  bool(false)
}
