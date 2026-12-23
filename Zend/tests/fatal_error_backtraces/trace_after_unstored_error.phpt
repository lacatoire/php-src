--TEST--
The trace of a fatal error after an error that is not stored
--INI--
fatal_error_backtraces=1
display_errors=0
--FILE--
<?php
function show()
{
    $error = error_get_last();
    echo $error['message'], ': ', isset($error['trace']) ? 'trace' : 'no trace', "\n";
}
register_shutdown_function(function () {
    show();
    try {
        new SplFileObject(__DIR__ . '/missing');
    } catch (RuntimeException) {
    }
    show();
    set_error_handler(fn () => true);
    trigger_error('handled', E_USER_WARNING);
    show();
    restore_error_handler();
    @trigger_error('stored', E_USER_WARNING);
    show();
});
function spin()
{
    while (true) {
    }
}
set_time_limit(1);
spin();
?>
--EXPECT--
Maximum execution time of 1 second exceeded: trace
Maximum execution time of 1 second exceeded: trace
Maximum execution time of 1 second exceeded: trace
stored: no trace
