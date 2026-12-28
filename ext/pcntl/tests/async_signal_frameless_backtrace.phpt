--TEST--
Backtrace of a signal handler that runs at the end of a frameless call
--EXTENSIONS--
pcntl
--FILE--
<?php
$done = false;
pcntl_async_signals(true);
pcntl_signal(SIGALRM, function () use (&$done, &$frame) {
    $frame = debug_backtrace()[1];
    $done = true;
});

function run(string $text, bool &$done): void
{
    while (!$done) {
        preg_match('/(?:\D+|<\d+>)*[!?]/', $text . 'foobar foobar');
    }
}

pcntl_alarm(1);
run(str_repeat('foobar ', 3), $done);

var_dump($frame['function'], $frame['args'][1] ?? null);
?>
--EXPECT--
string(10) "preg_match"
string(34) "foobar foobar foobar foobar foobar"
