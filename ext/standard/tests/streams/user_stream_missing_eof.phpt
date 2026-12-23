--TEST--
The data of a user stream without stream_eof() is returned
--FILE--
<?php
class Wrapper
{
    public $context;
    private $data = 'hello';

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }

    public function stream_read($count)
    {
        $data = $this->data;
        $this->data = '';
        return $data;
    }
}

stream_wrapper_register('test', 'Wrapper');
var_dump(fread(fopen('test://a', 'r'), 10));
var_dump(fgets(fopen('test://a', 'r')));
?>
--EXPECTF--
Warning: fread(): Wrapper::stream_eof is not implemented! Assuming EOF in %s on line %d
string(5) "hello"

Warning: fgets(): Wrapper::stream_eof is not implemented! Assuming EOF in %s on line %d
string(5) "hello"
