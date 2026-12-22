--TEST--
Relative paths when the working directory cannot be determined at startup
--SKIPIF--
<?php
if (PHP_OS_FAMILY !== 'Linux') die('skip Linux only');
?>
--FILE--
<?php
// The path of the directory is longer than PATH_MAX
$root = __DIR__ . '/getcwd_unknown_directory';
$name = str_repeat('a', 200);
$code = <<<'PHP'
var_dump(getcwd());
var_dump(file_exists("local"), file_get_contents("local"));
var_dump(trim(shell_exec("cat local")));
PHP;
$php = escapeshellarg(getenv('TEST_PHP_EXECUTABLE')) . ' -n -r ' . escapeshellarg($code);
passthru('mkdir ' . escapeshellarg($root) . ' && cd ' . escapeshellarg($root)
    . " && for i in 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20 21 22; do mkdir $name; cd -P $name; done"
    . " && echo content > local && $php");
?>
--CLEAN--
<?php
passthru('rm -rf ' . escapeshellarg(__DIR__ . '/getcwd_unknown_directory'));
?>
--EXPECT--
bool(false)
bool(true)
string(8) "content
"
string(7) "content"
