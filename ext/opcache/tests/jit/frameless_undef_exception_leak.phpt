--TEST--
JIT: a frameless call frees its operands when the undefined variable warning throws
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.jit_buffer_size=32M
opcache.jit=function
--FILE--
<?php
set_error_handler(function ($errno, $message) {
    throw new Exception($message);
});

function first($path) {
    return dirname("/a/b/$path", $undefined);
}
function second($path) {
    return str_contains($undefined, "/a/b/$path");
}
function third($path) {
    return str_replace("/a/$path", $undefined, "/b/$path");
}

function run($path, $count) {
    for ($i = 0; $i < $count; $i++) {
        foreach (['first', 'second', 'third'] as $function) {
            try {
                $function($path);
            } catch (Exception $e) {
            }
        }
    }
}

$path = str_repeat('x', 1000);
run($path, 10);
$before = memory_get_usage();
run($path, 100);
var_dump(memory_get_usage() - $before);
?>
--EXPECT--
int(0)
