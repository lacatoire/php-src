--TEST--
pcntl loaded with dl() in two requests of the same process
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!getenv('TEST_PHP_CGI_EXECUTABLE')) die('skip php-cgi not available');
if (!file_exists(ini_get('extension_dir') . '/pcntl.so')) die('skip pcntl is not built as a shared extension');
if (!function_exists('posix_kill')) die('skip posix is required');
?>
--FILE--
<?php
$script = __DIR__ . '/dl_pcntl_twice.inc.php';
file_put_contents($script, <<<'PHP'
<?php
dl('pcntl');
pcntl_async_signals(true);
pcntl_signal(SIGUSR1, function () { echo "signal\n"; });
posix_kill(posix_getpid(), SIGUSR1);
for ($i = 0; $i < 10; $i++) {}
echo "end\n";
PHP);
putenv('REDIRECT_STATUS');
putenv('SCRIPT_FILENAME');
putenv('PATH_TRANSLATED');
putenv('REQUEST_METHOD');
passthru('timeout 10 ' . escapeshellarg(getenv('TEST_PHP_CGI_EXECUTABLE')) . ' -n -q -T 2 -d enable_dl=1 -d extension_dir='
    . escapeshellarg(ini_get('extension_dir')) . ' ' . escapeshellarg($script) . ' 2>/dev/null', $status);
var_dump($status);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/dl_pcntl_twice.inc.php');
@unlink(__DIR__ . '/dl_pcntl_twice.loaded');
?>
--EXPECT--
signal
end
signal
end
int(0)
