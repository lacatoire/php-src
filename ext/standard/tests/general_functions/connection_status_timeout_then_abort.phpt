--TEST--
connection_status() keeps the timeout bit when the client disconnect is detected later
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!function_exists('proc_open')) die('skip proc_open required');
?>
--FILE--
<?php
$result = __DIR__ . '/connection_status_timeout_then_abort.txt';
$script = __DIR__ . '/connection_status_timeout_then_abort_child.inc';
file_put_contents($script, <<<'PHP'
<?php
ignore_user_abort(true);
set_time_limit(1);
register_shutdown_function(function () {
    echo str_repeat('x', 100000);
    flush();
    flush();
    file_put_contents($GLOBALS['argv'][1], (string) connection_status());
});
while (true) {}
PHP);

$process = proc_open(
    [PHP_BINARY, '-n', $script, $result],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes
);
fclose($pipes[1]);
proc_close($process);
var_dump(file_get_contents($result));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/connection_status_timeout_then_abort.txt');
@unlink(__DIR__ . '/connection_status_timeout_then_abort_child.inc');
?>
--EXPECT--
string(1) "3"
