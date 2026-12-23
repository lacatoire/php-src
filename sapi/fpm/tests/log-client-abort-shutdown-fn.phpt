--TEST--
FPM: Message logged by a shutdown function after a client abort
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
catch_workers_output = yes
EOT;

$code = <<<'EOT'
<?php
register_shutdown_function(function () {
    error_log("shutdown message");
});
usleep(200000);
for ($i = 1; $i <= 300; $i++) {
    error_log("item $i " . str_repeat("x", 90));
}
EOT;

$tester = new FPM\Tester($cfg, $code);
$tester->start(iniEntries: ['fastcgi.logging' => '1']);
$tester->expectLogStartNotices();

function record(int $type, string $content): string
{
    return pack('CCnnCC', 1, $type, 1, strlen($content), 0, 0) . $content;
}

$params = '';
foreach (['REQUEST_METHOD' => 'GET', 'SCRIPT_FILENAME' => $tester->makeSourceFile(), 'SERVER_PROTOCOL' => 'HTTP/1.1'] as $name => $value) {
    $params .= chr(strlen($name)) . pack('N', strlen($value) | 0x80000000) . $name . $value;
}
[$host, $port] = explode(':', $tester->getAddr());
$socket = fsockopen($host, (int) $port);
fwrite($socket, record(1, pack('nCxxxxx', 1, 0)) . record(4, $params) . record(4, '') . record(5, ''));
fclose($socket);

$tester->expectLogPattern('/PHP message: shutdown message/', timeoutSeconds: 5);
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
