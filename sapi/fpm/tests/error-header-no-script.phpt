--TEST--
FPM: fastcgi.error_header is not sent for a request without script after a fatal error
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
ping.path = /ping
catch_workers_output = yes
EOT;

$code = <<<EOT
<?php
undefined_function();
EOT;

$tester = new FPM\Tester($cfg, $code);
$tester->start(iniEntries: [
    'fastcgi.error_header' => '"HTTP/1.1 550 Failed"',
    'output_buffering'     => 4096,
]);
$tester->expectLogStartNotices();
$tester->request()->expectStatus('550 Failed');
$tester->request(uri: '/ping')->expectNoStatus()->expectBody('pong', 'text/plain');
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
