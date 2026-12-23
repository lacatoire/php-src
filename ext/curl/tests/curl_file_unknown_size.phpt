--TEST--
CURLFile with a stream whose size is unknown
--EXTENSIONS--
curl
--FILE--
<?php
include 'server.inc';
class Wrapper
{
    public $context;
    private $data = 'hello world';
    public function stream_open($path, $mode, $options, &$openedPath) { return true; }
    public function stream_read($count) { [$data, $this->data] = [$this->data, '']; return $data; }
    public function stream_eof() { return $this->data === ''; }
    public function stream_stat() { return []; }
}
stream_wrapper_register('test', 'Wrapper');
$curl = curl_init(curl_cli_server_start() . '/get.inc?test=file');
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, ['file' => new CURLFile('test://a', 'text/plain', 'a.txt')]);
var_dump(curl_exec($curl));
?>
--EXPECT--
string(19) "a.txt|text/plain|11"
