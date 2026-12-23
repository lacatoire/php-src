--TEST--
Overwriting the filtered array in the callback
--EXTENSIONS--
filter
--FILE--
<?php
$rows = ['a', 'b', 'c'];
$data = ['rows' => &$rows];
var_dump(filter_var($data, FILTER_CALLBACK, [
    'flags' => FILTER_REQUIRE_ARRAY,
    'options' => function ($value) use (&$rows) {
        $rows = null;
        return strtoupper($value);
    },
]));

$rows = ['a', 'b'];
filter_var($data, FILTER_CALLBACK, [
    'flags' => FILTER_REQUIRE_ARRAY,
    'options' => function ($value) use (&$rows) {
        for ($i = 0; $i < 20; $i++) {
            $rows[] = $i;
        }
        return strtoupper($value);
    },
]);
echo count($rows), "\n";
?>
--EXPECT--
array(1) {
  ["rows"]=>
  &NULL
}
42
