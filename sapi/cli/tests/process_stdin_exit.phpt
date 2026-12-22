--TEST--
exit() in the code of -B and -R stops the processing of the input
--SKIPIF--
<?php
include "skipif.inc";
?>
--FILE--
<?php
$php = getenv('TEST_PHP_EXECUTABLE');
$options = [
    ['-B', 'echo "B|"; exit;', '-R', 'echo $argn, "|";', '-E', 'echo "END";'],
    ['-R', 'echo $argn, "|"; exit;', '-E', 'echo "END";'],
    ['-R', 'echo $argn, "|"; exit(4);', '-E', 'echo "END";'],
    ['-R', 'echo $argn, "|";', '-E', 'echo "END";'],
];
foreach ($options as $arguments) {
    $process = proc_open([$php, '-n', ...$arguments], [['pipe', 'r'], ['pipe', 'w']], $pipes);
    fwrite($pipes[0], "a\nb\n");
    fclose($pipes[0]);
    echo stream_get_contents($pipes[1]), ' ', proc_close($process), "\n";
}
?>
--EXPECT--
B| 0
a| 0
a| 4
a|b|END 0
