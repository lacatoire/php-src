--TEST--
exit() is not replaced by an exception thrown while it destroys a generator or a fiber
--FILE--
<?php
function generator() {
    try {
        yield 1;
    } finally {
        echo "generator finally\n";
        throw new Exception("from finally");
    }
}

function run() {
    $generator = generator();
    $generator->current();
    $fiber = new Fiber(function () {
        try {
            Fiber::suspend();
        } finally {
            echo "fiber finally\n";
            throw new Exception("from finally");
        }
    });
    $fiber->start();
    exit("exit\n");
}

try {
    run();
} catch (Exception $e) {
    echo "caught ", $e->getMessage(), "\n";
}
echo "still running\n";
?>
--EXPECT--
exit
generator finally
fiber finally
