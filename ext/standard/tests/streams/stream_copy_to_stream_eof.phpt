--TEST--
feof() after a copy of a file or a pipe to its end
--FILE--
<?php
$file = __DIR__ . '/stream_copy_to_stream_eof';
file_put_contents("$file.in", 'hello');
$sources = ['pipe' => popen('echo hello', 'r'), 'file' => fopen("$file.in", 'r')];
foreach ($sources as $name => $source) {
    $target = fopen("$file.out", 'w');
    $turns = 0;
    while (!feof($source) && $turns < 5) {
        stream_copy_to_stream($source, $target);
        $turns++;
    }
    echo "$name: $turns\n";
}
// the end is not reached
$source = fopen("$file.in", 'r');
var_dump(stream_copy_to_stream($source, $target, 3), feof($source), fgetc($source));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/stream_copy_to_stream_eof.in');
@unlink(__DIR__ . '/stream_copy_to_stream_eof.out');
?>
--EXPECT--
pipe: 1
file: 1
int(3)
bool(false)
string(1) "l"
