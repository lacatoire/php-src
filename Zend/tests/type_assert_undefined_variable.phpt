--TEST--
A compiled call with an undefined variable argument reports the undefined variable
--FILE--
<?php
set_error_handler(function (int $level, string $message): bool {
    echo "handler: $message\n";
    return true;
});

function compiled(): void {
    array_map(strtoupper(...), $items);
}
function dynamic(): void {
    $map = 'array_map';
    $map(strtoupper(...), $items);
}

foreach (['compiled', 'dynamic'] as $case) {
    echo "$case\n";
    try {
        $case();
    } catch (TypeError $error) {
        echo $error->getMessage(), "\n";
    }
}

set_error_handler(function (int $level, string $message): bool {
    throw new Exception($message);
});
try {
    compiled();
} catch (Exception $e) {
    echo get_class($e), ': ', $e->getMessage(), "\n";
}
?>
--EXPECT--
compiled
handler: Undefined variable $items
array_map(): Argument #2 ($array) must be of type array, null given
dynamic
handler: Undefined variable $items
array_map(): Argument #2 ($array) must be of type array, null given
Exception: Undefined variable $items
