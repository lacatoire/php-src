--TEST--
feof() after an empty datagram
--FILE--
<?php
$server = stream_socket_server('udp://127.0.0.1:0', $errno, $error, STREAM_SERVER_BIND);
$client = stream_socket_client('udp://' . stream_socket_get_name($server, false));
stream_socket_sendto($client, '');
stream_socket_sendto($client, "later\n");
$streams = [$server];
$none = null;
stream_select($streams, $none, $none, 5);
var_dump(feof($server));
var_dump(stream_socket_recvfrom($server, 100));
var_dump(feof($server));
var_dump(fgets($server));
?>
--EXPECT--
bool(false)
string(0) ""
bool(false)
string(6) "later
"
