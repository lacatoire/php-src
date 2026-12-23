--TEST--
get_browser() with two sections that are the parent of each other
--FILE--
<?php
$ini = __DIR__ . '/browscap_parent_cycle.ini';
file_put_contents($ini, <<<'INI'
[Default Browser Capability Settings]
Browser=Default
[first]
Parent=second
Browser=First
[second]
Parent=first
Platform=Second
INI);
$code = 'echo json_encode(array_intersect_key(get_browser("first", true), ["browser" => 1, "platform" => 1]));';
$process = proc_open([PHP_BINARY, '-n', '-d', "browscap=$ini", '-r', $code], [1 => ['pipe', 'w']], $pipes);
$streams = [$pipes[1]];
$none = null;
if (stream_select($streams, $none, $none, 10) === 0) {
    proc_terminate($process, 9);
}
echo stream_get_contents($pipes[1]), "\n";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/browscap_parent_cycle.ini');
?>
--EXPECT--
{"browser":"First","platform":"Second"}
