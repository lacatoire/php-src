--TEST--
An invalid context does not truncate the file
--FILE--
<?php
$file = __DIR__ . '/fopen_invalid_context.txt';
file_put_contents($file, 'content');
$notAContext = fopen('php://memory', 'r');
try {
    fopen($file, 'w', false, $notAContext);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
try {
    file_put_contents($file, 'other', 0, $notAContext);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
var_dump(file_get_contents($file));
?>
--CLEAN--
<?php
unlink(__DIR__ . '/fopen_invalid_context.txt');
?>
--EXPECT--
fopen(): supplied resource is not a valid Stream-Context resource
file_put_contents(): supplied resource is not a valid Stream-Context resource
string(7) "content"
