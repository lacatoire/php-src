--TEST--
php -a: exit() and uncaught exceptions in the auto_prepend_file end the process
--EXTENSIONS--
readline
--SKIPIF--
<?php
if (!function_exists('proc_open')) die('skip proc_open() not available');
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$prepend = __DIR__ . '/shell_prepend_exit.inc.php';
foreach (['exit(4);', 'throw new Exception("message");', 'echo "prepended\n";'] as $code) {
    file_put_contents($prepend, "<?php $code");
    $process = proc_open(
        [getenv('TEST_PHP_EXECUTABLE'), '-n', '-d', "auto_prepend_file=$prepend", '-a'],
        [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']],
        $pipes
    );
    fwrite($pipes[0], "echo 'shell', ' opened';\n");
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    var_dump(str_contains($output, 'shell opened'), proc_close($process));
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/shell_prepend_exit.inc.php');
?>
--EXPECT--
bool(false)
int(4)
bool(false)
int(255)
bool(true)
int(0)
