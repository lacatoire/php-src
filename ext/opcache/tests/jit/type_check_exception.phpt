--TEST--
JIT TYPE_CHECK: exception thrown while the operand is released
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.file_update_protection=0
opcache.jit=1205
opcache.jit_buffer_size=32M
--EXTENSIONS--
opcache
--FILE--
<?php
function gen()
{
    try {
        yield 1;
    } finally {
        throw new Exception('from finally');
    }
}

function make()
{
    $generator = gen();
    $generator->current();
    return $generator;
}

function branch($make)
{
    try {
        if (!is_float($make())) {
            echo "still running\n";
        }
    } catch (Exception) {
        return 'caught';
    }
}

function value($make)
{
    try {
        return $make() === null;
    } catch (Exception) {
        return 'caught';
    }
}

function known()
{
    try {
        return is_object(make());
    } catch (Exception) {
        return 'caught';
    }
}

$results = [];
for ($i = 0; $i < 100; $i++) {
    $results[] = branch('make');
    $results[] = value('make');
    $results[] = known();
}
var_dump(array_count_values($results));
?>
--EXPECT--
array(1) {
  ["caught"]=>
  int(300)
}
