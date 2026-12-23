--TEST--
mime_content_type() on a socket
--EXTENSIONS--
fileinfo
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$code = 'var_dump(mime_content_type("php://stdin"));';
$process = proc_open([PHP_BINARY, '-n', '-r', $code], [['socket'], STDOUT, STDERR], $pipes);
fwrite($pipes[0], "%PDF-1.4\n");
fclose($pipes[0]);
proc_close($process);
?>
--EXPECT--
string(15) "application/pdf"
