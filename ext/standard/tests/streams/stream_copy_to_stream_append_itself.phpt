--TEST--
Copy of a file to itself in append mode
--FILE--
<?php
$file = __DIR__ . '/stream_copy_to_stream_append_itself.csv';
file_put_contents($file, "a,b\n");
// the length is only there to stop the copy
var_dump(stream_copy_to_stream(fopen($file, 'r'), fopen($file, 'a'), 1000));
var_dump(file_get_contents($file));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_to_stream_append_itself.csv');
?>
--EXPECT--
int(4)
string(8) "a,b
a,b
"
