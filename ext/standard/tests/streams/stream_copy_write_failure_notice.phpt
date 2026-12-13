--TEST--
copy() and stream_copy_to_stream() report a failed write between two files
--SKIPIF--
<?php
if (!file_exists('/dev/full')) die('skip /dev/full is required');
?>
--FILE--
<?php

$source = __DIR__ . '/stream_copy_write_failure_notice.txt';
file_put_contents($source, 'data');

var_dump(copy($source, '/dev/full'));
var_dump(stream_copy_to_stream(fopen($source, 'r'), fopen('/dev/full', 'w')));

?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_write_failure_notice.txt');
?>
--EXPECTF--
Notice: copy(): Write of 4 bytes failed with errno=28 No space left on device in %s on line %d
bool(false)

Notice: stream_copy_to_stream(): Write of 4 bytes failed with errno=28 No space left on device in %s on line %d
bool(false)
