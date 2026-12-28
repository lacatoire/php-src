--TEST--
stream_copy_to_stream() fails when the read timeout of the source socket expires
--FILE--
<?php
$domain = PHP_OS_FAMILY === 'Windows' ? STREAM_PF_INET : STREAM_PF_UNIX;
[$source, $writer] = stream_socket_pair($domain, STREAM_SOCK_STREAM, 0);
stream_set_timeout($source, 0, 200000);
fwrite($writer, 'hello');

$target = tmpfile();
var_dump(stream_copy_to_stream($source, $target));
var_dump(stream_get_meta_data($source)['timed_out']);

fwrite($writer, 'world');
fclose($writer);
var_dump(stream_copy_to_stream($source, $target));
var_dump(stream_get_meta_data($source)['timed_out']);

rewind($target);
var_dump(stream_get_contents($target));
?>
--EXPECT--
bool(false)
bool(true)
int(5)
bool(false)
string(10) "helloworld"
