--TEST--
Phar::interceptFileFuncs() is limited to the current request
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--SKIPIF--
<?php
include __DIR__ . '/../../../sapi/cli/tests/skipif.inc';
?>
--FILE--
<?php
include __DIR__ . '/../../../sapi/cli/tests/php_cli_server.inc';
$phar = new Phar(__DIR__ . '/intercept_next_request.phar');
$phar['data.txt'] = 'from the archive';
$phar['read.php'] = '<?php echo file_exists("data.txt") ? "intercepted" : "not intercepted", "\n";';
$file = var_export(__DIR__ . '/intercept_next_request.phar', true);
php_cli_server_start("if (isset(\$_GET['intercept'])) Phar::interceptFileFuncs(); else include 'phar://' . $file . '/read.php';", 'router.php', ['-d', 'opcache.enable=0']);
foreach (['', '?intercept', '', ''] as $query) {
    echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS . '/' . $query);
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/intercept_next_request.phar');
?>
--EXPECT--
not intercepted
not intercepted
not intercepted
