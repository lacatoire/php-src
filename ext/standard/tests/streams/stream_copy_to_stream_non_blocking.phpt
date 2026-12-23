--TEST--
Copy from a non-blocking socket or pipe
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$file = __DIR__ . '/stream_copy_to_stream_non_blocking.log';
$target = fopen($file, 'w');
[$reader, $writer] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
$process = proc_open('cat', [['pipe', 'r'], ['pipe', 'w']], $pipes);
foreach (['socket' => [$reader, $writer], 'pipe' => [$pipes[1], $pipes[0]]] as $name => [$source, $input]) {
    echo $name, "\n";
    stream_set_blocking($source, false);
    var_dump(stream_copy_to_stream($source, $target));
    fwrite($input, 'hello');
    $streams = [$source];
    $none = null;
    stream_select($streams, $none, $none, 5);
    var_dump(stream_copy_to_stream($source, $target));
}
var_dump(file_get_contents($file));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_to_stream_non_blocking.log');
?>
--EXPECT--
socket
int(0)
int(5)
pipe
int(0)
int(5)
string(10) "hellohello"
