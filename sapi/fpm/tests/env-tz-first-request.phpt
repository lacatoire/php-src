--TEST--
FPM: env[TZ] applies to the C library from the first request of a worker
--SKIPIF--
<?php
include "skipif.inc";
if (!extension_loaded('calendar')) die('skip calendar extension not available');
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
env[TZ] = <+14>-14
EOT;

// 1970-01-01 12:00 UTC is already the next day in this time zone
$code = <<<EOT
<?php
echo unixtojd(43200) - gregoriantojd(1, 1, 1970);
EOT;

putenv('TZ=UTC');
$tester = new FPM\Tester($cfg, $code);
$tester->start();
$tester->expectLogStartNotices();
$tester->request()->expectBody('1');
$tester->request()->expectBody('1');
$tester->terminate();
$tester->expectLogTerminatingNotices();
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
