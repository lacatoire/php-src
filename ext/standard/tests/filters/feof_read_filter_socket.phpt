--TEST--
feof() on a closed socket with a read filter that holds data
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
function open()
{
    [$writer, $reader] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
    fwrite($writer, "header\na");
    fclose($writer);
    fgets($reader);
    stream_filter_append($reader, 'convert.base64-encode', STREAM_FILTER_READ);
    return $reader;
}

$stream = open();
$data = '';
while (!feof($stream)) {
    $data .= fread($stream, 1024);
}
var_dump($data);

var_dump(fread(open(), 1024));
?>
--EXPECT--
string(4) "YQ=="
string(4) "YQ=="
