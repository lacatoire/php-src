--TEST--
stream_copy_to_stream() clears the stat cache
--FILE--
<?php
$file = __DIR__ . '/stream_copy_to_stream_stat_cache';
file_put_contents("$file.in", 'hello');
$source = fopen("$file.in", 'r');
$target = fopen("$file.out", 'w');
var_dump(filesize("$file.out"));
stream_copy_to_stream($source, $target);
var_dump(filesize("$file.out"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_to_stream_stat_cache.in');
@unlink(__DIR__ . '/stream_copy_to_stream_stat_cache.out');
?>
--EXPECT--
int(0)
int(5)
