--TEST--
Copy of a file larger than the capacity of a pipe
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
file_put_contents(__DIR__ . '/stream_copy_to_stream_file_to_pipe.in', str_repeat('x', 200000));

$process = proc_open('wc -c', [['pipe', 'r'], ['pipe', 'w']], $pipes);
var_dump(stream_copy_to_stream(fopen(__DIR__ . '/stream_copy_to_stream_file_to_pipe.in', 'r'), $pipes[0]));
fclose($pipes[0]);
echo 'received: ', stream_get_contents($pipes[1]);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_to_stream_file_to_pipe.in');
?>
--EXPECT--
int(200000)
received: 200000
