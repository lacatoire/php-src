--TEST--
feof() and fgets() after a write in the middle of the data
--FILE--
<?php
$handle = fopen('php://temp', 'w+');
class Memory
{
    public $context;
    private $data = "one\ntwo\nthree\n";
    private $position = 0;
    public function stream_open($path, $mode, $options, &$openedPath) { return true; }
    public function stream_read($count)
    {
        $data = substr($this->data, $this->position, $count);
        $this->position += strlen($data);
        return $data;
    }
    public function stream_write($data)
    {
        $this->data = substr_replace($this->data, $data, $this->position, strlen($data));
        $this->position += strlen($data);
        return strlen($data);
    }
    public function stream_eof() { return $this->position >= strlen($this->data); }
    public function stream_seek($offset, $whence) { $this->position = $offset; return true; }
    public function stream_tell() { return $this->position; }
}
stream_wrapper_register('memory', 'Memory');
$handle = fopen('memory://a', 'r+');
var_dump(fgets($handle), fwrite($handle, 'X'), feof($handle), fgets($handle), fgets($handle), feof($handle));
?>
--EXPECT--
string(4) "one
"
int(1)
bool(false)
string(3) "wo
"
string(6) "three
"
bool(true)
