--TEST--
CURLOPT_INFILE: fatal error in stream_seek() while the stream is converted to a FILE*
--EXTENSIONS--
curl
--FILE--
<?php
class SeekingStream
{
    public $context;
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
            trigger_error('stop', E_USER_ERROR);
        }
        return true;
    }
}

stream_wrapper_register('seeking', 'SeekingStream');
$handle = fopen('seeking://file', 'r');
fread($handle, 1);
curl_setopt(curl_init('file:///dev/null'), CURLOPT_INFILE, $handle);
?>
--EXPECTF--
%AFatal error: stop in %s on line %d
