--TEST--
Stream errors are reported in shutdown functions after a fatal error in a stream operation
--FILE--
<?php
class FailingStream
{
    public $context;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        eval('class A implements Countable {}');
    }
}

stream_wrapper_register('failing', 'FailingStream');
register_shutdown_function(function () {
    var_dump(opendir(__DIR__ . '/missing'));
});
fopen('failing://file', 'r');
?>
--EXPECTF--
Fatal error: Class A contains 1 abstract method and must therefore be declared abstract or implement the remaining method (Countable::count) in %s on line %d
%AWarning: opendir(): Failed to open directory: No such file or directory in %s on line %d
bool(false)
