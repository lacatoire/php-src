--TEST--
convert.iconv.* and an incremental flush
--EXTENSIONS--
iconv
--SKIPIF--
<?php
if (ICONV_IMPL !== 'glibc') die('skip glibc iconv only');
if (PHP_OS_FAMILY === 'Windows') die('skip no Unix sockets on Windows');
?>
--FILE--
<?php
[$reader, $writer] = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0);
stream_set_blocking($reader, false);
stream_filter_append($reader, 'convert.iconv.UTF-8/UTF-16LE', STREAM_FILTER_READ);
fwrite($writer, "\xC3");
$data = fread($reader, 10);
fwrite($writer, "\xA9");
$data .= fread($reader, 10);
var_dump(bin2hex($data), feof($reader));

$file = __DIR__ . '/iconv_stream_filter_flush.txt';
$handle = fopen($file, 'w');
stream_filter_append($handle, 'convert.iconv.ISO-8859-1/ISO-2022-KR', STREAM_FILTER_WRITE);
fwrite($handle, "a\n");
fflush($handle);
fwrite($handle, "b\n");
fclose($handle);
$header = "\x1b$)C";
var_dump(substr_count(file_get_contents($file), $header));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/iconv_stream_filter_flush.txt');
?>
--EXPECT--
string(4) "e900"
bool(false)
int(1)
