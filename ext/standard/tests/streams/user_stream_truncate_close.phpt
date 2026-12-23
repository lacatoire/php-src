--TEST--
stream_truncate() closes its own stream
--FILE--
<?php
class Wrapper
{
    public $context;
    public function stream_open($path, $mode, $options, &$openedPath) { return true; }
    public function stream_truncate($size)
    {
        var_dump(fclose($GLOBALS['handle']));
        return 123;
    }
}
stream_wrapper_register('wrapper', 'Wrapper');
$handle = fopen('wrapper://a', 'r+');
var_dump(ftruncate($handle, 10), fclose($handle));
?>
--EXPECTF--
Warning: fclose(): cannot close the provided stream, as it must not be manually closed in %s on line %d
bool(false)

Warning: ftruncate(): %s in %s on line %d
bool(false)
bool(true)
