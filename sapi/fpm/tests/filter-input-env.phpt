--TEST--
FPM: filter_input(INPUT_ENV) with an environment variable
--EXTENSIONS--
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
clear_env = no
env[FROM_POOL] = pool
php_admin_value[variables_order] = EGPCS
EOT;

$code = <<<'EOT'
<?php
echo filter_input(INPUT_ENV, 'FROM_ENV'), ' ', filter_input(INPUT_ENV, 'FROM_POOL'), ' ', filter_input(INPUT_ENV, 'REQUEST_METHOD');
EOT;

$tester = new FPM\Tester($cfg, $code);
$tester->start(envVars: ['FROM_ENV' => 'env'] + getenv());
$tester->expectLogStartNotices();
$tester->request()->expectBody('env pool GET');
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
