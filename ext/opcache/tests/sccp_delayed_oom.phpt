--TEST--
SCCP must not cache a function call result evaluated while an out-of-memory error is pending
--EXTENSIONS--
opcache
--SKIPIF--
<?php
if (getenv('USE_ZEND_ALLOC') === '0') die('skip Zend MM disabled');
?>
--CONFLICTS--
server
--FILE--
<?php
$dir = __DIR__ . '/sccp_delayed_oom';
@mkdir($dir);

file_put_contents($dir . '/payload.php', '<?php
function sccp_delayed_oom() {
    return unpack("C*", "' . str_repeat('a', 1024 * 1024) . '");
}
return sccp_delayed_oom();
');

file_put_contents($dir . '/index.php', <<<'PHP'
<?php
ini_set('memory_limit', $_GET['limit']);
echo count(require __DIR__ . '/payload.php'), PHP_EOL;
PHP);

include 'php_cli_server.inc';
$ini = trim((string) getenv('TEST_PHP_EXTRA_ARGS'));
$ini .= ($ini !== '' ? ' ' : '') . '-d opcache.enable=1 -d opcache.enable_cli=1 -d opcache.file_update_protection=0';
php_cli_server_start($ini);

$context = stream_context_create(['http' => ['ignore_errors' => true]]);
$url = 'http://' . PHP_CLI_SERVER_ADDRESS . '/sccp_delayed_oom/index.php?limit=';

$response = file_get_contents($url . '8M', false, $context);
var_dump(str_contains($response, 'Allowed memory size'));
echo file_get_contents($url . '-1', false, $context);
?>
--CLEAN--
<?php
$dir = __DIR__ . '/sccp_delayed_oom';
@unlink($dir . '/payload.php');
@unlink($dir . '/index.php');
@rmdir($dir);
?>
--EXPECT--
bool(true)
1048576
