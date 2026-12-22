--TEST--
The sodium password algorithms are removed when the extension loaded with dl() is unloaded
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!getenv('TEST_PHP_CGI_EXECUTABLE')) die('skip php-cgi not available');
if (!file_exists(ini_get('extension_dir') . '/sodium.so')) die('skip sodium is not built as a shared extension');
if (in_array('argon2id', password_algos())) die('skip argon2 is built in the core');
?>
--FILE--
<?php
$script = __DIR__ . '/dl_password_algos.inc.php';
file_put_contents($script, <<<'PHP'
<?php
$loaded = __DIR__ . '/dl_password_algos.loaded';
if (!file_exists($loaded)) {
    touch($loaded);
    var_dump(dl('sodium'));
    return;
}
echo implode(',', password_algos()), "\n";
try {
    password_hash('a', 'argon2id');
} catch (Throwable $e) {
    echo $e::class, ': ', $e->getMessage(), "\n";
}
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
@unlink(__DIR__ . '/dl_password_algos.inc.php');
@unlink(__DIR__ . '/dl_password_algos.loaded');
?>
--EXPECT--
bool(true)
2y
ValueError: password_hash(): Argument #2 ($algo) must be a valid password hashing algorithm
int(0)
