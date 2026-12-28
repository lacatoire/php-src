--TEST--
forward_static_call() and forward_static_call_array() forward the called class to __callStatic()
--FILE--
<?php
class A
{
    public static function real()
    {
        return static::class;
    }

    public static function __callStatic($name, $arguments)
    {
        return static::class . ' ' . $name . ' ' . implode(',', $arguments);
    }

    public static function run()
    {
        var_dump(forward_static_call(['A', 'real']));
        var_dump(forward_static_call(['A', 'magic'], 1, 2));
        var_dump(forward_static_call_array(['A', 'magic'], [1, 2]));
    }
}

class B extends A
{
}

B::run();
A::run();

try {
    forward_static_call(['A', 'magic']);
} catch (Throwable $e) {
    echo $e::class, ': ', $e->getMessage(), "\n";
}
?>
--EXPECT--
string(1) "B"
string(11) "B magic 1,2"
string(11) "B magic 1,2"
string(1) "A"
string(11) "A magic 1,2"
string(11) "A magic 1,2"
Error: Cannot call forward_static_call() when no class scope is active
