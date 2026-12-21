--TEST--
proc_open() without $cwd starts the child in the directory set by chdir()
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$dir = __DIR__ . '/proc_open_cwd_from_chdir';
mkdir($dir);
chdir($dir);
$process = proc_open(['pwd'], [1 => ['pipe', 'w']], $pipes);
var_dump(trim(stream_get_contents($pipes[1])) === realpath($dir));
fclose($pipes[1]);
proc_close($process);
?>
--CLEAN--
<?php
@rmdir(__DIR__ . '/proc_open_cwd_from_chdir');
?>
--EXPECT--
bool(true)
