--TEST--
FILTER_CALLBACK with a callback that returns by reference
--EXTENSIONS--
filter
--FILE--
<?php
function &clean($value)
{
    $result = trim($value);
    return $result;
}

foreach ([' a ', ' b '] as $input) {
    $clean = filter_var($input, FILTER_CALLBACK, ['options' => 'clean']);
    var_dump(is_string($clean), $clean === trim($input));
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
