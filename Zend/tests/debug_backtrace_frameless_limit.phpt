--TEST--
debug_backtrace() counts a frameless call in its limit
--FILE--
<?php
spl_autoload_register(function ($class) {
    for ($limit = 0; $limit < 5; $limit++) {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, $limit);
        echo $limit, ': ', implode(' ', array_map(fn($frame) => $frame['function'], array_slice($trace, 1))), "\n";
    }
});

function check() {
    class_exists('Foo');
}

check();
?>
--EXPECT--
0: class_exists check
1: 
2: class_exists
3: class_exists check
4: class_exists check
