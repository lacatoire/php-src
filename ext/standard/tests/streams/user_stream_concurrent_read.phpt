--TEST--
Reading a user stream while a fiber is suspended in its stream_read()
--FILE--
<?php
class SuspendingStream
{
    public $context;
    private $position = 0;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }

    public function stream_read($count)
    {
        $data = str_repeat('a', min($count, 100000 - $this->position));
        $this->position += strlen($data);
        if (Fiber::getCurrent()) {
            Fiber::suspend();
        }
        return $data;
    }

    public function stream_stat()
    {
        return [];
    }

    public function stream_eof()
    {
        return $this->position >= 100000;
    }
}

stream_wrapper_register('suspending', 'SuspendingStream');
$handle = fopen('suspending://file', 'r');

$fiber = new Fiber(fn() => fread($handle, 8192));
$fiber->start();
$content = fread($handle, 100);
$fiber->resume();
$content .= $fiber->getReturn() . stream_get_contents($handle);

var_dump(strlen($content), trim($content, 'a'));
?>
--EXPECT--
int(100000)
string(0) ""
