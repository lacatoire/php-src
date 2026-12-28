--TEST--
An error handler cannot close the stream during the warning of a built-in filter
--EXTENSIONS--
zlib
--FILE--
<?php
$handle = null;
set_error_handler(function ($severity, $message) use (&$handle) {
    echo $message, "\n";
    if (is_resource($handle)) {
        fclose($handle);
    }
});

$handle = fopen('php://memory', 'w+');
$filter = stream_filter_append($handle, 'zlib.inflate', STREAM_FILTER_WRITE);
var_dump(fwrite($handle, 'not compressed'));
stream_filter_remove($filter);
var_dump(fclose($handle));

$handle = fopen('php://memory', 'w+');
fwrite($handle, 'not compressed');
rewind($handle);
stream_filter_append($handle, 'zlib.inflate', STREAM_FILTER_READ);
var_dump(fread($handle, 100));
var_dump(fclose($handle));
?>
--EXPECTF--
fwrite(): zlib: data error

Warning: fclose(): %d is not a valid stream resource in %s on line %d
bool(false)
bool(true)
fread(): zlib: data error

Warning: fclose(): %d is not a valid stream resource in %s on line %d
bool(false)
bool(true)
