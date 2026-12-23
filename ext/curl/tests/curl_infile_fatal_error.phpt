--TEST--
Fatal error while the stream of CURLOPT_INFILE is converted
--EXTENSIONS--
curl
--FILE--
<?php
class Slow
{
    public $context;
    private $seeks = 0;

    function stream_open($path, $mode, $options, &$opened) { return true; }
    function stream_read($count) { return 'abc'; }
    function stream_eof() { return false; }
    function stream_stat() { return []; }
    function stream_tell() { return 1; }
    function stream_seek($offset, $whence)
    {
        if (++$this->seeks == 2) {
            set_time_limit(1);
            while (true);
        }
        return true;
    }
}
stream_wrapper_register('slow', 'Slow');

$handle = fopen('slow://a', 'r');
fread($handle, 1);
curl_setopt(curl_init('file:///dev/null'), CURLOPT_INFILE, $handle);
?>
--EXPECTF--
Fatal error: Maximum execution time of 1 second exceeded in %s on line %d
