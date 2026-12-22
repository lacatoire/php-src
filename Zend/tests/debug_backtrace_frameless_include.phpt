--TEST--
debug_backtrace() lists a frameless call once when it runs during an include
--FILE--
<?php
class Wrapper {
    public $context;

    function stream_open() {
        class_exists('Foo');
        return false;
    }
}

stream_wrapper_register('demo', 'Wrapper');
spl_autoload_register(function ($class) {
    foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $frame) {
        echo $frame['function'], ' ', $frame['line'] ?? '-', "\n";
    }
});

@include 'demo://file';
?>
--EXPECTF--
{closure:%s:12} -
class_exists 6
stream_open 18
include 18
