--TEST--
Closing the other stream while a copy is suspended in a user wrapper
--FILE--
<?php
class SuspendingStream
{
    public $context;
    private $done = false;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }

    public function stream_write($data)
    {
        Fiber::suspend();
        return strlen($data);
    }

    public function stream_read($count)
    {
        if ($this->done) {
            return '';
        }
        Fiber::suspend();
        $this->done = true;
        return 'data';
    }

    public function stream_eof()
    {
        return $this->done;
    }
}

function copyAndClose($source, $target, $closed)
{
    $copy = new Fiber(fn() => stream_copy_to_stream($source, $target));
    $copy->start();
    var_dump(fclose($closed));
    while (!$copy->isTerminated()) {
        $copy->resume();
    }
    var_dump($copy->getReturn(), fclose($closed));
}

stream_wrapper_register('suspending', 'SuspendingStream');

$source = fopen('php://memory', 'w+');
fwrite($source, str_repeat('a', 20000));
rewind($source);
copyAndClose($source, fopen('suspending://target', 'w'), $source);

$target = fopen('php://memory', 'w+');
copyAndClose(fopen('suspending://source', 'r'), $target, $target);
?>
--EXPECTF--
Warning: fclose(): %d is not a valid stream resource in %s on line %d
bool(false)
int(20000)
bool(true)

Warning: fclose(): %d is not a valid stream resource in %s on line %d
bool(false)
int(4)
bool(true)
