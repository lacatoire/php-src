--TEST--
The arguments of a frameless call in a backtrace are not references
--FILE--
<?php
spl_autoload_register(function ($class) {
    throw new Exception();
});

function check(string &$class) {
    try {
        class_exists($class);
    } catch (Exception $e) {
        $class = 'changed later';
        var_dump($e->getTrace()[1]['args']);
    }
}

$class = 'Foo';
check($class);
?>
--EXPECT--
array(1) {
  [0]=>
  string(3) "Foo"
}
