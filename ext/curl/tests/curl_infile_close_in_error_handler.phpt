--TEST--
CURLOPT_INFILE: the stream cannot be closed while it is converted to a FILE*
--EXTENSIONS--
curl
--FILE--
<?php
class SeekingStream
{
    public $context;
    public static $handle;
    private $seeks = 0;

    public function stream_open($path, $mode, $options, &$openedPath)
    {
        return true;
    }

    public function stream_read($count)
    {
        return 'abc';
    }

    public function stream_eof()
    {
        return false;
    }

    public function stream_stat()
    {
        return [];
    }

    public function stream_tell()
    {
        return 1;
    }

    public function stream_seek($offset, $whence)
    {
        if (++$this->seeks === 2) {
            var_dump(fclose(self::$handle));
        }
        return true;
    }
}

stream_wrapper_register('seeking', 'SeekingStream');
SeekingStream::$handle = fopen('seeking://file', 'r');
fread(SeekingStream::$handle, 1);
$curl = curl_init('file:///dev/null');
var_dump(curl_setopt($curl, CURLOPT_INFILE, SeekingStream::$handle));
unset($curl);
var_dump(fclose(SeekingStream::$handle));
?>
--EXPECTF--
Warning: fclose(): %d is not a valid stream resource in %s on line %d
bool(false)
bool(true)
bool(true)
