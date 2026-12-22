--TEST--
ob_tidyhandler is removed when the extension loaded with dl() is unloaded
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!getenv('TEST_PHP_CGI_EXECUTABLE')) die('skip php-cgi not available');
if (!file_exists(ini_get('extension_dir') . '/tidy.so')) die('skip tidy is not built as a shared extension');
?>
--FILE--
<?php
$script = __DIR__ . '/dl_output_handler.inc.php';
file_put_contents($script, <<<'PHP'
<?php
$loaded = __DIR__ . '/dl_output_handler.loaded';
if (!file_exists($loaded)) {
    touch($loaded);
    var_dump(dl('tidy'));
    return;
}
var_dump(@ob_start('ob_tidyhandler'));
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
@unlink(__DIR__ . '/dl_output_handler.inc.php');
@unlink(__DIR__ . '/dl_output_handler.loaded');
?>
--EXPECT--
bool(true)
bool(false)
end
int(0)
