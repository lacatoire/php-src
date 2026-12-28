--TEST--
fgets() on a filtered socket returns a line as soon as it has arrived
--FILE--
<?php
$domain = PHP_OS_FAMILY === 'Windows' ? STREAM_PF_INET : STREAM_PF_UNIX;
[$server, $client] = stream_socket_pair($domain, STREAM_SOCK_STREAM, 0);
stream_set_timeout($client, 2);
stream_filter_append($client, 'string.toupper', STREAM_FILTER_READ);

fwrite($server, "hello\n");
var_dump(fgets($client));
var_dump(stream_get_meta_data($client)['timed_out']);
?>
--EXPECT--
string(6) "HELLO
"
bool(false)
