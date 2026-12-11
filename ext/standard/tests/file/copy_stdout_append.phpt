--TEST--
copy(): destination is php://stdout redirected in append mode
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$source = __DIR__ . '/copy_stdout_append.src';
$log = __DIR__ . '/copy_stdout_append.log';
file_put_contents($source, "DATA\n");
file_put_contents($log, "X\n");

$code = 'var_dump(copy($argv[1], "php://stdout"));';
$cmd = escapeshellarg(PHP_BINARY) . ' -n -r ' . escapeshellarg($code) . ' '
    . escapeshellarg($source) . ' >> ' . escapeshellarg($log);
shell_exec($cmd);
echo file_get_contents($log);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/copy_stdout_append.src');
@unlink(__DIR__ . '/copy_stdout_append.log');
?>
--EXPECT--
X
DATA
bool(true)
