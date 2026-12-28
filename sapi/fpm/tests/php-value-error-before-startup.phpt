--TEST--
FPM: PHP_VALUE that raises an error is logged to a file, between two requests
--EXTENSIONS--
session
--SKIPIF--
<?php include "skipif.inc"; ?>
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
catch_workers_output = yes
EOT;

$code = <<<EOT
<?php
echo "pid ", getmypid();
EOT;

$log = __DIR__ . '/php-value-error-before-startup.log';
$tester = new FPM\Tester($cfg, $code);
$tester->start(iniEntries: ['log_errors' => '1', 'error_log' => $log]);
$tester->expectLogStartNotices();
$body = $tester->request()->getBody();
$tester->request(headers: ['PHP_VALUE' => 'session.sid_length=40'])->expectBody($body);
$tester->request()->expectBody($body);
$tester->terminate();
$tester->close();
echo file_get_contents($log);

?>
Done
--EXPECTF--
[%s] PHP Deprecated:  %s: session.sid_length INI setting is deprecated in Unknown on line 0
Done
--CLEAN--
<?php
require_once "tester.inc";
FPM\Tester::clean();
@unlink(__DIR__ . '/php-value-error-before-startup.log');
?>
