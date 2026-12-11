--TEST--
call_user_func_array() with array_slice() sends string keys as named arguments
--FILE--
<?php
function g($x = 'dx', $y = 'dy') {
    echo "x=$x y=$y\n";
}

$in = ['y' => 'Y', 'x' => 'X'];
call_user_func_array('g', array_slice($in, 0, 2));
$slice = 'array_slice';
call_user_func_array('g', $slice($in, 0, 2));
call_user_func_array('g', array_slice(['a', 'y' => 'Y', 'x' => 'X'], 0, 2));
call_user_func_array('g', array_slice(['x' => 'X', 'y' => 'Y'], 1, 1));

try {
    call_user_func_array('g', array_slice(['x' => 'X', 'b'], 0, 2));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
x=X y=Y
x=X y=Y
x=a y=Y
x=dx y=Y
Cannot use positional argument after named argument
