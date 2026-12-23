--TEST--
A failed or partial write with a write filter
--FILE--
<?php
class Small
{
    public static $stored = '';
    public $context;
    public function stream_open($path, $mode, $options, &$openedPath) { return true; }
    public function stream_write($data)
    {
        $accepted = substr($data, 0, 5 - strlen(self::$stored));
        self::$stored .= $accepted;
        return strlen($accepted);
    }
    public function stream_flush() { return true; }
}
stream_wrapper_register('small', 'Small');

$stream = fopen('small://a', 'w');
stream_filter_append($stream, 'string.toupper', STREAM_FILTER_WRITE);
var_dump(fwrite($stream, 'hello world'), Small::$stored);
fclose($stream);

// the filter writes when the stream is closed
Small::$stored = '';
$stream = fopen('small://a', 'w');
stream_filter_append($stream, 'convert.base64-encode', STREAM_FILTER_WRITE);
var_dump(fwrite($stream, 'a'), fwrite($stream, 'bcd'), fclose($stream), Small::$stored);

// everything is written
Small::$stored = '';
$stream = fopen('small://a', 'w');
stream_filter_append($stream, 'convert.base64-encode', STREAM_FILTER_WRITE);
var_dump(fwrite($stream, 'a'), fclose($stream), Small::$stored);
?>
--EXPECT--
bool(false)
string(5) "HELLO"
int(1)
int(3)
bool(false)
string(5) "YWJjZ"
int(1)
bool(true)
string(4) "YQ=="
