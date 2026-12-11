--TEST--
A named argument for a by-reference parameter whose warning throws does not free a stale slot
--FILE--
<?php
function g($a = null, $b = null) {}
function f($a = null, &$x = null) {}

set_error_handler(function ($n, $m) {
    throw new Exception($m);
});

function run() {
    $call = 'call_user_func_array';
    $string = str_repeat("A", 40);
    for ($i = 0; $i < 3; $i++) {
        $call('g', [null, $string]);
        try {
            $call('f', ['x' => 1]);
        } catch (Exception $e) {
        }
    }
    debug_zval_dump($string);
}
run();
?>
--EXPECT--
string(40) "AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA" refcount(2)
