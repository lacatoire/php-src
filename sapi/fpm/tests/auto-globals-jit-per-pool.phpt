--TEST--
FPM: auto_globals_jit disabled per pool with opcache
--EXTENSIONS--
opcache
filter
--SKIPIF--
<?php
include "skipif.inc";
?>
--FILE--
<?php

require_once "tester.inc";

$cfg = <<<EOT
[global]
error_log = {{FILE:LOG}}
[unconfined]
listen = {{ADDR}}
pm = static
pm.max_children = 1
php_admin_value[auto_globals_jit] = 0
EOT;

$code = <<<'EOT'
<?php
echo filter_input(INPUT_SERVER, 'REQUEST_METHOD'), ' ', $_SERVER['REQUEST_METHOD'];
EOT;

$opcache = ini_get('extension_dir') . DIRECTORY_SEPARATOR . 'opcache.' . PHP_SHLIB_SUFFIX;
$extraArgs = is_file($opcache) ? ['-dzend_extension=' . $opcache] : [];
$ini = ['opcache.enable' => '1', 'opcache.file_update_protection' => '0'];

$tester = new FPM\Tester($cfg, $code);
$tester->start($extraArgs, iniEntries: $ini);
$tester->expectLogStartNotices();
$tester->request()->expectBody('GET GET');
$tester->request()->expectBody('GET GET');
$tester->terminate();
$tester->close();
?>
Done
--EXPECT--
Done
--CLEAN--
<?php
require_once "tester.inc";
FPM\Tester::clean();
?>
