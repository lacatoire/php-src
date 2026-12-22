--TEST--
The include frame of a backtrace does not show the file of the error handler
--FILE--
<?php
function trace() {
    foreach (debug_backtrace() as $frame) {
        echo $frame['function'], ' ', count($frame['args'] ?? []), "\n";
    }
}
set_error_handler(function () {
    trace();
    return true;
});
include_once __DIR__ . '/missing.inc';
?>
--EXPECTF--
trace 0
{closure:%s:%d} 4
include_once 0
trace 0
{closure:%s:%d} 4
include_once 0
