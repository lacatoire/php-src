--TEST--
Forward seek on a socket with a read filter
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
foreach ([4, 9000] as $offset) {
    [$reader, $writer] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
    $data = 'he' . str_repeat('x', $offset) . 'world';
    fwrite($writer, dechex(strlen($data)) . "\r\n$data\r\n0\r\n\r\n");
    fclose($writer);
    stream_filter_append($reader, 'dechunk', STREAM_FILTER_READ);
    var_dump(fread($reader, 2), fseek($reader, $offset, SEEK_CUR), fread($reader, 5));
}
?>
--EXPECT--
string(2) "he"
int(0)
string(5) "world"
string(2) "he"
int(0)
string(5) "world"
