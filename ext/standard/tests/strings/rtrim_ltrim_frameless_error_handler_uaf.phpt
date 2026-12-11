--TEST--
rtrim(), ltrim(): error handler releasing the arguments of a frameless call
--FILE--
<?php
set_error_handler(function (int $errno, string $errstr) {
    global $string, $characters;
    echo $errstr, "\n";
    $characters = null;
    $string = null;
    $GLOBALS['filler'] = str_repeat('Z', 40);
    return true;
});

$string = 'Q' . str_repeat('x', 38) . 'Q';
$characters = 'z..a' . str_repeat('Q', 39);
var_dump(rtrim($string, $characters));

$string = 'Q' . str_repeat('x', 38) . 'Q';
$characters = 'z..a' . str_repeat('Q', 39);
var_dump(ltrim($string, $characters));
?>
--EXPECT--
rtrim(): Invalid '..'-range, '..'-range needs to be incrementing
string(39) "Qxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
ltrim(): Invalid '..'-range, '..'-range needs to be incrementing
string(39) "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxQ"
