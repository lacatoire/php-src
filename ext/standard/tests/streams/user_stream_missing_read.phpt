--TEST--
A user stream without stream_read()
--FILE--
<?php
class NoRead
{
    public $context;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }
}

stream_wrapper_register('noread', 'NoRead');
var_dump(fread(fopen('noread://a', 'r'), 10));
?>
--EXPECTF--
Warning: fread(): NoRead::stream_read is not implemented! in %s on line %d
bool(false)
