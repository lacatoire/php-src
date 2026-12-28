--TEST--
#[\Deprecated]: no leak when the error handler throws
--FILE--
<?php
#[Deprecated]
function f(...$args) { return 1; }

class Magic {
    #[Deprecated]
    public function __call($name, $args) { return 1; }

    #[Deprecated]
    public static function __callStatic($name, $args) { return 1; }
}

set_error_handler(function ($type, $message) {
    throw new Exception($message);
});

$closure = f(...);
$magic = new Magic();

// One function per call, a single one would hide the leak from the JIT
$tests = [
    'named arguments' => function () { f(x: 1); },
    'closure' => function () { Closure::fromCallable('f')(1); },
    '__invoke()' => function () use ($closure) { $closure->__invoke(1); },
    '__call()' => function () use ($magic) { $magic->foo(1); },
    '__callStatic()' => function () { Magic::foo(1); },
];

function run(Closure $test): void
{
    try {
        $test();
        echo "No exception\n";
    } catch (Exception) {
    }
}

foreach ($tests as $name => $test) {
    run($test);
    $before = memory_get_usage();
    for ($i = 0; $i < 100; $i++) {
        run($test);
    }
    echo $name, ': ', memory_get_usage() - $before < 1000 ? 'ok' : 'leak', "\n";
}
?>
--EXPECT--
named arguments: ok
closure: ok
__invoke(): ok
__call(): ok
__callStatic(): ok
