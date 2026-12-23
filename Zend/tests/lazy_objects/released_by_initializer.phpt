--TEST--
A lazy object is released by its own initializer
--FILE--
<?php
class Child { public $a = 1; }
class Holder { public $child; }
$functions = [
    'serialize' => fn ($holder) => serialize($holder),
    'var_export' => fn ($holder) => var_export($holder, true),
    'clone' => function () {
        $child = (new ReflectionClass(Child::class))->newLazyProxy(
            function () use (&$child) {
                return $child = new Child();
            }
        );
        clone $child;
    },
];
foreach ($functions as $name => $function) {
    $holder = new Holder();
    $holder->child = (new ReflectionClass(Child::class))->newLazyProxy(
        function () use ($holder) {
            return $holder->child = new Child();
        }
    );
    try {
        $function($holder);
        echo $name, ": done
";
    } catch (Error $error) {
        echo $name, ': ', $error->getMessage(), "\n";
    }
}
?>
--EXPECT--
serialize: Lazy object was released during initialization
var_export: done
clone: Lazy object was released during initialization
