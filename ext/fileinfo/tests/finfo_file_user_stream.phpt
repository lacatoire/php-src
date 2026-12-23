--TEST--
mime_content_type() on a user stream without stream_cast()
--EXTENSIONS--
fileinfo
--FILE--
<?php
class Mem
{
    public $context;
    private $data = "%PDF-1.4\n";
    function stream_open($path, $mode, $options, &$opened) { return true; }
    function stream_read($count) { [$chunk, $this->data] = [$this->data, '']; return $chunk; }
    function stream_eof() { return $this->data === ''; }
    function stream_stat() { return []; }
}
stream_wrapper_register('mem', 'Mem');
var_dump(mime_content_type('mem://a'));
?>
--EXPECT--
string(15) "application/pdf"
