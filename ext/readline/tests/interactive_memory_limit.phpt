--TEST--
Interactive shell after a memory limit error
--EXTENSIONS--
readline
--SKIPIF--
<?php
if (READLINE_LIB !== "readline") die('skip readline only');
?>
--FILE--
<?php
$php = getenv('TEST_PHP_EXECUTABLE');
$ini = getenv('TEST_PHP_EXTRA_ARGS');
$process = proc_open("$php $ini -d memory_limit=32M -a", [['pipe', 'r'], ['pipe', 'w'], STDERR], $pipes);
fwrite($pipes[0], "str_repeat('a', 1 << 30);\n");
fwrite($pipes[0], "echo json_encode(explode(',', 'x,y')), PHP_EOL;\n");
fwrite($pipes[0], "str_repeat('a', 1 << 30);\n");
fclose($pipes[0]);
$output = stream_get_contents($pipes[1]);
var_dump(substr_count($output, 'Fatal error: Allowed memory size'));
var_dump(str_contains($output, '["x","y"]'));
?>
--EXPECT--
int(2)
bool(true)
