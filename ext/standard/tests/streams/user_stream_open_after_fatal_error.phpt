--TEST--
A shutdown function can open the URL whose stream_open() raised a fatal error
--FILE--
<?php
class FailingStream
{
    public $context;
    public static $fail = true;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        if (self::$fail) {
            eval('class A implements Countable {}');
        }
        return true;
    }
}

stream_wrapper_register('failing', 'FailingStream');
register_shutdown_function(function () {
    FailingStream::$fail = false;
    var_dump(fopen('failing://log', 'a'));
});
fopen('failing://log', 'a');
?>
--EXPECTF--
Fatal error: Class A contains 1 abstract method and must therefore be declared abstract or implement the remaining method (Countable::count) in %s on line %d
%Aresource(%d) of type (stream)
