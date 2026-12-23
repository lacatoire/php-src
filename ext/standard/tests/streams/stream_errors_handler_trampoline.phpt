--TEST--
The stream error handler goes through __call()
--FILE--
<?php
class Logger
{
    public function __call($name, $arguments)
    {
        echo $name, ': ', count($arguments), "\n";
    }
}
$context = stream_context_create(['stream' => ['error_handler' => [new Logger(), 'log']]]);
@file_get_contents(__DIR__ . '/missing', false, $context);
$start = memory_get_usage();
ob_start();
for ($i = 0; $i < 1000; $i++) {
    @file_get_contents(__DIR__ . '/missing', false, $context);
}
ob_end_clean();
var_dump(memory_get_usage() - $start < 50000);
?>
--EXPECT--
log: 1
bool(true)
