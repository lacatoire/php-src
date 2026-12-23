--TEST--
The iterator moves during a stat call
--FILE--
<?php
class Remote
{
    public $context;
    private $position = 0;

    public function dir_opendir($path, $options)
    {
        return true;
    }

    public function dir_readdir()
    {
        return $this->position < 5 ? 'entry_number_' . $this->position++ : false;
    }

    public function dir_rewinddir()
    {
        $this->position = 0;
        return true;
    }

    public function url_stat($path, $flags)
    {
        Fiber::suspend();
        return ['mode' => 0100644, 'size' => 7];
    }
}

stream_wrapper_register('remote', 'Remote');
$iterator = new DirectoryIterator('remote://dir');

$work = function () use ($iterator) {
    $iterator->isFile();
    $iterator->next();
};
$first = new Fiber($work);
$second = new Fiber($work);
$first->start();
$second->start();
$first->resume();
$second->resume();
echo "done\n";
?>
--EXPECT--
done
