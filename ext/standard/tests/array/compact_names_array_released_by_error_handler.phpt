--TEST--
compact(): error handler releasing the array of names being iterated
--FILE--
<?php
function test() {
    $sub = [];
    $sub[] = 'missing';
    $sub[] = 'other';
    $sub[] = 'a_variable_that_is_defined';
    $a_variable_that_is_defined = 1;
    $names = [&$sub];
    set_error_handler(function (int $errno, string $errstr) use (&$sub) {
        echo $errstr, "\n";
        $sub = null;
        for ($i = 1; $i <= 24; $i++) {
            $GLOBALS['filler'][] = array_fill(0, $i, 'Z');
            $GLOBALS['filler'][] = str_repeat('Z', $i * 8);
        }
        return true;
    });
    var_dump(compact($names));
}
test();
?>
--EXPECT--
compact(): Undefined variable $missing
compact(): Undefined variable $other
array(1) {
  ["a_variable_that_is_defined"]=>
  int(1)
}
